<?php

namespace App\Http\Controllers;

use App\Models\GaleriePhoto;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class GalerieController extends Controller
{
    public function index(Request $request): View
    {
        $categorie = trim((string) $request->query('categorie', ''));

        $toutesActives = GaleriePhoto::actif()->ordonnees()->get();
        $categoriesComptees = $toutesActives
            ->filter(fn (GaleriePhoto $p): bool => filled($p->categorie))
            ->groupBy('categorie')
            ->map->count();

        $photos = $categorie !== ''
            ? $toutesActives->where('categorie', $categorie)->values()
            : $toutesActives;

        return view('pages.galerie', [
            'photos' => $photos,
            'totalPhotos' => $toutesActives->count(),
            'categorieActive' => $categorie,
            'categoriesComptees' => $categoriesComptees,
            'categoriesLabels' => GaleriePhoto::categoriesDisponibles(),
        ]);
    }
}
