<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreAvisRequest;
use App\Models\Avis;
use Illuminate\Http\RedirectResponse;

class AvisController extends Controller
{
    public function store(StoreAvisRequest $request): RedirectResponse
    {
        $data = $request->validated();

        Avis::create([
            'excursion_id' => $data['excursion_id'] ?? null,
            'nom' => $data['nom'],
            'ville' => $data['ville'] ?? null,
            'note' => (int) $data['note'],
            'commentaire' => $data['commentaire'],
            'publie' => true,
        ]);

        return back()->with('avis_ok', __('Merci :nom ! Votre avis a bien été publié.', ['nom' => $data['nom']]));
    }
}
