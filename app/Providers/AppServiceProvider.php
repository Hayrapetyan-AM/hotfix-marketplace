<?php

namespace App\Providers;

use App\Contracts\Repositories\OrderRepositoryInterface;
use App\Contracts\Repositories\ProjectRepositoryInterface;
use App\Events\PaymentCompleted;
use App\Listeners\SendPaymentConfirmationNotification;
use App\Repositories\OrderRepository;
use App\Repositories\ProjectRepository;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(ProjectRepositoryInterface::class, ProjectRepository::class);
        $this->app->bind(OrderRepositoryInterface::class, OrderRepository::class);
    }

    public function boot(): void
    {
        Event::listen(PaymentCompleted::class, SendPaymentConfirmationNotification::class);
    }
}
