<?php

namespace App\DTOs;

readonly class CreateCheckoutSessionData
{
    public function __construct(
        public int $userId,
        public int $projectId,
        public string $successUrl,
        public string $cancelUrl,
        public string $licenseType = 'regular',
    ) {}
}
