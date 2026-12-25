<?php

namespace App\Http\Controllers;

use App\Contracts\ExcursionRepositoryInterface;
use App\Contracts\ReservationRequestLinkGenerator;
use App\Http\Requests\StoreReservationRequest;
use App\Http\Resources\ReservationResource;
use App\Models\Parametre;
use App\Services\ReservationService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class ReservationController extends Controller
{
    public function __construct(
        private readonly ReservationService $service,
        private readonly ReservationRequestLinkGenerator $requestLinkGenerator,
        private readonly ExcursionRepositoryInterface $excursions,
    ) {}

    public function create(Request $request): View
    {
        $catalogue = $this->excursions->catalogueComplet();
        $selection = $catalogue->firstWhere('slug', (string) $request->query('excursion', ''));

        return view('reservations.create', [
            'catalogue' => $catalogue,
            'selection' => $selection,
            'agence' => Parametre::agence(),
            'delai' => (int) config('teranga.reservation.delai_min_jours'),
            'horizon' => (int) config('teranga.reservation.horizon_jours'),
            'voyageursMax' => (int) config('teranga.reservation.voyageurs_max'),
        ]);
    }

    public function store(StoreReservationRequest $request): JsonResponse|RedirectResponse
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
                'excursion_nom' => $reservation->excursion?->nom,
                'date_excursion' => $reservation->date_excursion->format('d/m/Y'),
                'voyageurs' => $reservation->voyageurs,
                'lieu_depart' => $reservation->lieu_depart,
                'whatsapp_url' => $whatsAppUrl,
            ]);
    }
}
