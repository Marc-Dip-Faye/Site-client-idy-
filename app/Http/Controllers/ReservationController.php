<?php

namespace App\Http\Controllers;

use App\Contracts\ExcursionRepositoryInterface;
use App\Contracts\ReservationRequestLinkGenerator;
use App\Http\Requests\StoreReservationRequest;
use App\Http\Resources\ReservationResource;
use App\Services\ReservationService;
use Illuminate\Http\Request;

class ReservationController extends Controller
{
    public function __construct(
        private readonly ReservationService $service,
        private readonly ReservationRequestLinkGenerator $requestLinkGenerator,
        private readonly ExcursionRepositoryInterface $excursions,
    ) {}

    public function create(Request $request)
    {
        $catalogue = $this->excursions->catalogueComplet();
        $selection = $catalogue->firstWhere('slug', (string) $request->query('excursion', ''));

        return view('reservations.create', [
            'catalogue' => $catalogue,
            'selection' => $selection,
            'delai' => (int) config('teranga.reservation.delai_min_jours'),
            'horizon' => (int) config('teranga.reservation.horizon_jours'),
            'voyageursMax' => (int) config('teranga.reservation.voyageurs_max'),
        ]);
    }

    public function store(StoreReservationRequest $request)
    {
        $reservation = $this->service->creer($request->toData());
        $whatsAppUrl = $this->requestLinkGenerator->pourDemande($reservation);

        if ($request->expectsJson()) {
            return (new ReservationResource($reservation))
                ->additional(['whatsapp_url' => $whatsAppUrl])
                ->response()
                ->setStatusCode(201);
        }

        return redirect()
            ->route('reservations.create', ['excursion' => $reservation->excursion?->slug])
            ->with('reservation', [
                'reference' => $reservation->reference,
                'whatsapp_url' => $whatsAppUrl,
            ]);
    }
}
