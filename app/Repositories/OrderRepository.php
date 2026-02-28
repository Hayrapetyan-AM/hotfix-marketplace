<?php

namespace App\Repositories;

use App\Contracts\Repositories\OrderRepositoryInterface;
use App\Models\Order;

class OrderRepository implements OrderRepositoryInterface
{
    public function create(array $data): Order
    {
        return Order::create($data);
    }

    public function findByUuid(string $uuid): ?Order
    {
        return Order::with(['user', 'project', 'transaction', 'license'])->where('uuid', $uuid)->first();
    }

    public function findByStripeSessionId(string $sessionId): ?Order
    {
        return Order::query()
            ->whereHas('transaction', fn ($q) => $q->where('stripe_session_id', $sessionId))
            ->with(['user', 'project', 'transaction', 'license'])
            ->first();
    }
}
