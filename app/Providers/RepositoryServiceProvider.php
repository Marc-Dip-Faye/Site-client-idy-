<?php

namespace App\Providers;

use App\Contracts\ExcursionRepositoryInterface;
use App\Contracts\ReservationRequestLinkGenerator;
use App\Contracts\ReferenceGeneratorInterface;
use App\Contracts\ReservationRepositoryInterface;
use App\Repositories\EloquentExcursionRepository;
use App\Repositories\EloquentReservationRepository;
use App\Services\ReservationReferenceGenerator;
use App\Services\WhatsAppReservationRequestLink;
use Illuminate\Support\ServiceProvider;

class RepositoryServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(ExcursionRepositoryInterface::class, EloquentExcursionRepository::class);
        $this->app->bind(ReservationRepositoryInterface::class, EloquentReservationRepository::class);
        $this->app->bind(ReferenceGeneratorInterface::class, ReservationReferenceGenerator::class);
        $this->app->bind(ReservationRequestLinkGenerator::class, WhatsAppReservationRequestLink::class);
    }
}
