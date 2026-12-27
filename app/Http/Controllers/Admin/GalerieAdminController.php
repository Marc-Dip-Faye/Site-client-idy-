<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\SaveGaleriePhotoRequest;
use App\Models\Excursion;
use App\Models\GaleriePhoto;
use App\Services\MediaUploadService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class GalerieAdminController extends Controller
{
    public function __construct(private readonly MediaUploadService $media) {}

    public function index(Request $request): View
    {
        $categorie = trim((string) $request->query('categorie', ''));

        $query = GaleriePhoto::query()->ordonnees();

        if ($categorie !== '') {
            $query->where('categorie', $categorie);
        }

        $photos = $query->paginate(18)->withQueryString();
        $categories = GaleriePhoto::categoriesDisponibles();

        return view('admin.galerie.index', compact('photos', 'categorie', 'categories'));
    }

    public function store(SaveGaleriePhotoRequest $request): RedirectResponse
    {
        $validated = $request->validated();
        $ordreBase = isset($validated['ordre']) ? (int) $validated['ordre'] : ((int) GaleriePhoto::max('ordre') + 1);
        $titreBase = filled($validated['titre'] ?? null) ? (string) $validated['titre'] : (($validated['lieu'] ?? null) ?: 'Activité Baobab Free Life Travel');

        $fichiers = [];
        if ($request->hasFile('photo_files')) {
            $fichiers = (array) $request->file('photo_files');
        } elseif ($request->hasFile('photo_file')) {
            $fichiers = [$request->file('photo_file')];
        }

        $ajoutees = 0;

        foreach ($fichiers as $index => $fichier) {
            if (! $fichier || ! $fichier->isValid()) {
                continue;
            }

            $url = $this->media->enregistrerImage($fichier, 'galerie');
            $titre = count($fichiers) > 1 && filled($validated['titre'])
                ? $titreBase.' ('.($index + 1).')'
                : $titreBase;

            GaleriePhoto::create([
                'titre' => $titre,
                'legende' => $validated['legende'] ?: null,
                'categorie' => $validated['categorie'] ?: 'Moments',
                'lieu' => $validated['lieu'] ?: null,
                'photo_url' => $url,
                'ordre' => $ordreBase + $ajoutees,
                'actif' => (bool) $validated['actif'],
            ]);

            $ajoutees++;
        }

        if ($ajoutees === 0 && filled($validated['photo_url'])) {
            $url = Excursion::urlPhoto($validated['photo_url']);

            if ($url === null) {
                return back()->withInput()->withErrors(['photo_url' => 'L’URL de l’image n’est pas valide (utilisez https://…).']);
            }

            GaleriePhoto::create([
                'titre' => $titreBase,
                'legende' => $validated['legende'] ?: null,
                'categorie' => $validated['categorie'] ?: 'Moments',
                'lieu' => $validated['lieu'] ?: null,
                'photo_url' => $url,
                'ordre' => $ordreBase,
                'actif' => (bool) $validated['actif'],
            ]);

            $ajoutees = 1;
        }

        return redirect()
            ->route('admin.galerie.index')
            ->with('status', $ajoutees > 1 ? $ajoutees.' photos ajoutées à la galerie.' : 'Photo ajoutée à la galerie.');
    }

    public function edit(GaleriePhoto $photo): View
    {
        return view('admin.galerie.edit', [
            'photo' => $photo,
            'categories' => GaleriePhoto::categoriesDisponibles(),
        ]);
    }

    public function update(SaveGaleriePhotoRequest $request, GaleriePhoto $photo): RedirectResponse
    {
        $validated = $request->validated();
        $photoUrl = $photo->photo_url;

        if ($request->hasFile('photo_file')) {
            $this->media->supprimerSiLocal($photo->photo_url);
            $photoUrl = $this->media->enregistrerImage($request->file('photo_file'), 'galerie');
        } elseif (filled($validated['photo_url']) && $validated['photo_url'] !== $photo->photo_url) {
            $nouvelle = Excursion::urlPhoto($validated['photo_url']);
            if ($nouvelle === null) {
                return back()->withInput()->withErrors(['photo_url' => 'L’URL de l’image n’est pas valide.']);
            }
            $this->media->supprimerSiLocal($photo->photo_url);
            $photoUrl = $nouvelle;
        }

        $photo->update([
            'titre' => $validated['titre'],
            'legende' => $validated['legende'] ?: null,
            'categorie' => $validated['categorie'] ?: null,
            'lieu' => $validated['lieu'] ?: null,
            'photo_url' => $photoUrl,
            'ordre' => (int) ($validated['ordre'] ?? $photo->ordre),
            'actif' => (bool) $validated['actif'],
        ]);

        return redirect()
            ->route('admin.galerie.index')
            ->with('status', 'La photo « '.$photo->titre.' » a été mise à jour.');
    }

    public function toggleActif(GaleriePhoto $photo): RedirectResponse
    {
        $photo->update(['actif' => ! $photo->actif]);

        return back()->with('status', 'Photo « '.$photo->titre.' » '.($photo->actif ? 'affichée dans la galerie' : 'masquée').'.');
    }

    public function destroy(GaleriePhoto $photo): RedirectResponse
    {
        $this->media->supprimerSiLocal($photo->photo_url);
        $titre = $photo->titre;
        $photo->delete();

        return redirect()
            ->route('admin.galerie.index')
            ->with('status', 'La photo « '.$titre.' » a été supprimée.');
    }
}
