<?php

namespace App\Http\Controllers\Admin;

use App\Enums\StatutReservation;
use App\Http\Controllers\Controller;
use App\Models\Avis;
use App\Models\Destination;
use App\Models\Excursion;
use App\Models\GaleriePhoto;
use App\Models\Reservation;
use Illuminate\Contracts\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $avisStats = Avis::publies()
            ->selectRaw('count(*) as total, coalesce(avg(note), 0) as moyenne')
            ->first();

        $kpis = [
            'excursions_actives' => Excursion::actif()->count(),
            'excursions_total' => Excursion::count(),
            'destinations_total' => Destination::count(),
            'galerie_total' => GaleriePhoto::actif()->count(),
            'demandes_non_lues' => Reservation::nonLues()->count(),
            'demandes_en_attente' => Reservation::avecStatut(StatutReservation::EnAttente)->count(),
            'demandes_total' => Reservation::count(),
            'avis_publies' => (int) ($avisStats->total ?? 0),
            'note_moyenne' => round((float) ($avisStats->moyenne ?? 0), 1),
        ];

        $dernieresDemandes = Reservation::with('excursion:id,nom,slug')
            ->latest()
            ->take(5)
            ->get();

        $derniersAvis = Avis::with('excursion:id,nom,slug')
            ->latest()
            ->take(4)
            ->get();

        return view('admin.dashboard', compact('kpis', 'dernieresDemandes', 'derniersAvis'));
    }
}
