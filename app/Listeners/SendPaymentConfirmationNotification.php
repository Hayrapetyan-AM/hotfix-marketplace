<?php

namespace App\Listeners;

use App\Events\PaymentCompleted;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Support\Facades\Log;

class SendPaymentConfirmationNotification implements ShouldQueue
{
    public function handle(PaymentCompleted $event): void
    {
        $order = $event->order;
        // Optional: send email to customer with license key and download link
        Log::info('Payment completed', [
            'order_uuid' => $order->uuid,
            'user_id' => $order->user_id,
            'project_id' => $order->project_id,
        ]);
    }
}
