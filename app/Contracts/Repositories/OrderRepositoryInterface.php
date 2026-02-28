<?php

namespace App\Contracts\Repositories;

use App\Models\Order;

interface OrderRepositoryInterface
{
    public function create(array $data): Order;

    public function findByUuid(string $uuid): ?Order;

    public function findByStripeSessionId(string $sessionId): ?Order;
}
