<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Avis;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class AvisAdminController extends Controller
{
    public function index(Request $request): View
    {
        $filtre = (string) $request->query('filtre', '');

        $query = Avis::query()->with('excursion:id,nom,slug')->latest();

        if ($filtre === 'publies') {
            $query->where('publie', true);
        } elseif ($filtre === 'masques') {
            $query->where('publie', false);
        }

        $avis = $query->paginate(15)->withQueryString();

        return view('admin.avis.index', compact('avis', 'filtre'));
    }

    public function togglePublie(Avis $avis): RedirectResponse
    {
        $avis->update(['publie' => ! $avis->publie]);

        $etat = $avis->publie ? 'publié' : 'masqué';

        return back()->with('status', 'Avis de '.$avis->nom.' '.$etat.' (notes recalculées automatiquement).');
    }

    public function destroy(Avis $avis): RedirectResponse
    {
        $nom = $avis->nom;
        $avis->delete();

        return back()->with('status', 'Avis de '.$nom.' supprimé (notes recalculées).');
    }
}
