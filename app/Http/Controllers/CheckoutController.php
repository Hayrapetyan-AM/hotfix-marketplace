<?php

namespace App\Http\Controllers;

use App\DTOs\CreateCheckoutSessionData;
use App\Models\Project;
use App\Services\Payment\PaymentService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class CheckoutController extends Controller
{
    public function __construct(
        protected PaymentService $paymentService
    ) {}

    public function redirect(Request $request): RedirectResponse
    {
        $request->validate([
            'project_id' => 'required|exists:projects,id',
            'license_type' => 'sometimes|in:regular,extended',
        ]);

        $project = Project::active()->findOrFail($request->project_id);

        if (Auth::user()->hasPurchased($project)) {
            return redirect()->route('projects.show', $project->slug)
                ->with('info', 'You already own this project.');
        }

        $data = new CreateCheckoutSessionData(
            userId: Auth::id(),
            projectId: (int) $request->project_id,
            successUrl: route('checkout.success') . '?session_id={CHECKOUT_SESSION_ID}',
            cancelUrl: route('projects.show', $project->slug),
            licenseType: $request->get('license_type', 'regular')
        );

        $url = $this->paymentService->createCheckoutSession($data);

        return redirect($url);
    }

    public function success(Request $request): View|RedirectResponse
    {
        $sessionId = $request->get('session_id');
        if (!$sessionId) {
            return redirect()->route('home')->with('error', 'Invalid session.');
        }

        $order = $this->paymentService->fulfillSession($sessionId);

        if (!$order || $order->user_id !== Auth::id()) {
            return redirect()->route('dashboard')->with('error', 'Could not verify payment.');
        }

        return view('checkout.success', ['order' => $order->load('project')]);
    }
}
