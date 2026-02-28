<?php

namespace App\Services\Payment;

use App\DTOs\CreateCheckoutSessionData;
use App\Enums\LicenseType;
use App\Enums\OrderStatus;
use App\Enums\TransactionStatus;
use App\Events\PaymentCompleted;
use App\Models\Order;
use App\Models\Transaction;
use App\Repositories\OrderRepository;
use Illuminate\Support\Facades\DB;
use Stripe\Checkout\Session as StripeSession;
use Stripe\Exception\ApiErrorException;
use Stripe\StripeClient;

class PaymentService
{
    public function __construct(
        protected OrderRepository $orderRepository
    ) {}

    protected function stripe(): StripeClient
    {
        return new StripeClient(config('services.stripe.secret'));
    }

    /**
     * Create a Stripe Checkout Session for one-time purchase.
     * Returns the session URL to redirect the customer.
     */
    public function createCheckoutSession(CreateCheckoutSessionData $data): string
    {
        $project = \App\Models\Project::findOrFail($data->projectId);
        $user = \App\Models\User::findOrFail($data->userId);

        $order = DB::transaction(function () use ($data, $project, $user) {
            $order = $this->orderRepository->create([
                'user_id' => $data->userId,
                'project_id' => $data->projectId,
                'amount' => $project->price,
                'currency' => config('services.stripe.currency', 'usd'),
                'status' => OrderStatus::Pending,
                'license_type' => LicenseType::tryFrom($data->licenseType) ?? LicenseType::Regular,
            ]);

            Transaction::create([
                'order_id' => $order->id,
                'amount' => $project->price,
                'currency' => config('services.stripe.currency', 'usd'),
                'status' => TransactionStatus::Pending,
                'metadata' => [
                    'user_id' => $data->userId,
                    'project_id' => $data->projectId,
                    'order_uuid' => $order->uuid,
                ],
            ]);

            return $order;
        });

        $transaction = $order->transaction;

        $sessionParams = [
            'payment_method_types' => ['card'],
            'line_items' => [
                [
                    'price_data' => [
                        'currency' => strtolower($order->currency),
                        'product_data' => [
                            'name' => $project->title,
                            'description' => $project->short_description,
                            'images' => $project->thumbnail_path ? [asset('storage/' . $project->thumbnail_path)] : [],
                        ],
                        'unit_amount' => (int) round($project->price * 100), // Stripe uses cents
                    ],
                    'quantity' => 1,
                ],
            ],
            'mode' => 'payment',
            'success_url' => $data->successUrl . '?session_id={CHECKOUT_SESSION_ID}',
            'cancel_url' => $data->cancelUrl,
            'client_reference_id' => $order->uuid,
            'customer_email' => $user->email,
            'metadata' => [
                'order_id' => $order->id,
                'order_uuid' => $order->uuid,
                'project_id' => $project->id,
            ],
        ];

        $session = $this->stripe()->checkout->sessions->create($sessionParams);

        $transaction->update([
            'stripe_session_id' => $session->id,
        ]);

        return $session->url;
    }

    /**
     * Verify and fulfill payment from Stripe Checkout Session (idempotent).
     * Call this from success page or webhook.
     */
    public function fulfillSession(string $sessionId): ?Order
    {
        $session = $this->retrieveSession($sessionId);
        if (!$session || $session->payment_status !== 'paid') {
            return null;
        }

        $order = $this->orderRepository->findByStripeSessionId($sessionId);
        if (!$order || $order->status === OrderStatus::Completed) {
            return $order; // already fulfilled
        }

        return DB::transaction(function () use ($order, $session) {
            $order->update(['status' => OrderStatus::Completed]);

            $order->transaction->update([
                'status' => TransactionStatus::Succeeded,
                'stripe_payment_intent_id' => $session->payment_intent ?? null,
                'paid_at' => now(),
            ]);

            $license = $order->license;
            if (!$license) {
                $order->project->increment('sales_count');
                $order->license()->create([
                    'user_id' => $order->user_id,
                    'project_id' => $order->project_id,
                    'license_type' => $order->license_type,
                    'status' => \App\Enums\LicenseStatus::Active,
                ]);
            }

            event(new PaymentCompleted($order->fresh(['user', 'project', 'license'])));

            return $order;
        });
    }

    public function retrieveSession(string $sessionId): ?StripeSession
    {
        try {
            return $this->stripe()->checkout->sessions->retrieve($sessionId, ['expand' => ['payment_intent']]);
        } catch (ApiErrorException) {
            return null;
        }
    }
}
