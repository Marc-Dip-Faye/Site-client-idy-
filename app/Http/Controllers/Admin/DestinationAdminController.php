<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\SaveDestinationRequest;
use App\Models\Destination;
use App\Models\Excursion;
use App\Services\MediaUploadService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;

class DestinationAdminController extends Controller
{
    public function __construct(private readonly MediaUploadService $media) {}

    public function index(): View
    {
        $destinations = Destination::ordonnees()->get();
        $comptes = Excursion::query()
            ->selectRaw('region, count(*) as total')
            ->groupBy('region')
            ->pluck('total', 'region');

        return view('admin.destinations.index', compact('destinations', 'comptes'));
    }

    public function create(): View
    {
        return view('admin.destinations.form', [
            'destination' => new Destination([
                'actif' => true,
                'ordre' => (int) Destination::max('ordre') + 1,
                'couleur' => '#1F5C60',
                'scene' => 'scene-hero',
            ]),
        ]);
    }

    public function store(SaveDestinationRequest $request): RedirectResponse
    {
        $data = $this->preparer($request);
        $destination = Destination::create($data);

        return redirect()
            ->route('admin.destinations.index')
            ->with('status', 'La destination « '.$destination->nom.' » a bien été ajoutée.');
    }

    public function edit(Destination $destination): View
    {
        return view('admin.destinations.form', compact('destination'));
    }

    public function update(SaveDestinationRequest $request, Destination $destination): RedirectResponse
    {
        $ancienNom = $destination->nom;
        $data = $this->preparer($request, $destination);
        $destination->update($data);

        if ($ancienNom !== $destination->nom) {
            Excursion::where('region', $ancienNom)->update(['region' => $destination->nom]);
        }

        return redirect()
            ->route('admin.destinations.index')
            ->with('status', 'La destination « '.$destination->nom.' » a été mise à jour.');
    }

    public function destroy(Destination $destination): RedirectResponse
    {
        $excursionsLiees = Excursion::where('region', $destination->nom)->count();
        if ($excursionsLiees > 0) {
            return back()->with('error', 'Impossible de supprimer « '.$destination->nom.' » car '.$excursionsLiees.' excursion'.($excursionsLiees > 1 ? 's y sont reliées' : ' y est reliée').'. Modifiez ou supprimez ces excursions d’abord.');
        }

        $this->media->supprimerSiLocal($destination->photo_url);
        $nom = $destination->nom;
        $destination->delete();

        return redirect()
            ->route('admin.destinations.index')
            ->with('status', 'La destination « '.$nom.' » a été supprimée.');
    }

    /**
     * @return array<string, mixed>
     */
    private function preparer(SaveDestinationRequest $request, ?Destination $destination = null): array
    {
        $validated = $request->validated();
        $photoUrl = $destination?->photo_url;

        if ($request->hasFile('photo_file')) {
            $this->media->supprimerSiLocal($destination?->photo_url);
            $photoUrl = $this->media->enregistrerImage($request->file('photo_file'), 'destinations');
        } elseif (array_key_exists('photo_url', $validated)) {
            $nouvelleUrl = Excursion::urlPhoto($validated['photo_url']);

            if ($nouvelleUrl !== $destination?->photo_url) {
                $this->media->supprimerSiLocal($destination?->photo_url);
            }

            $photoUrl = $nouvelleUrl;
        }

        return [
            'nom' => $validated['nom'],
            'slug' => $validated['slug'],
            'accroche' => $validated['accroche'],
            'photo_url' => $photoUrl,
            'photo_alt' => $validated['photo_alt'] ?? null,
            'scene' => $validated['scene'] ?? 'scene-hero',
            'couleur' => $validated['couleur'] ?? '#1F5C60',
            'ordre' => (int) ($validated['ordre'] ?? 0),
            'actif' => (bool) $validated['actif'],
        ];
    }
}
