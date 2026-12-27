<?php

namespace App\Http\Controllers\Admin;

use App\Enums\CategorieExcursion;
use App\Enums\DureeExcursion;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\SaveExcursionRequest;
use App\Models\Destination;
use App\Models\Excursion;
use App\Services\MediaUploadService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class ExcursionAdminController extends Controller
{
    public function __construct(private readonly MediaUploadService $media) {}

    public function index(Request $request): View
    {
        $q = trim((string) $request->query('q', ''));
        $statut = (string) $request->query('statut', '');

        $query = Excursion::query()->withCount(['reservations', 'avis']);

        if ($q !== '') {
            $query->recherche($q);
        }

        if ($statut === 'actif') {
            $query->where('actif', true);
        } elseif ($statut === 'brouillon') {
            $query->where('actif', false);
        }

        $excursions = $query->orderBy('ordre')->orderBy('nom')->paginate(12)->withQueryString();

        return view('admin.excursions.index', compact('excursions', 'q', 'statut'));
    }

    public function create(): View
    {
        return view('admin.excursions.form', [
            'excursion' => new Excursion(['actif' => true, 'groupe_max' => 12, 'ordre' => (int) Excursion::max('ordre') + 1]),
            'categories' => CategorieExcursion::cases(),
            'durees' => DureeExcursion::cases(),
            'destinations' => Destination::ordonnees()->get(),
            'scenes' => $this->scenes(),
        ]);
    }

    public function store(SaveExcursionRequest $request): RedirectResponse
    {
        $data = $this->preparerAttributs($request);

        $excursion = Excursion::create($data);

        return redirect()
            ->route('admin.excursions.edit', $excursion)
            ->with('status', 'L’excursion « '.$excursion->nom.' » a bien été créée.');
    }

    public function edit(Excursion $excursion): View
    {
        return view('admin.excursions.form', [
            'excursion' => $excursion,
            'categories' => CategorieExcursion::cases(),
            'durees' => DureeExcursion::cases(),
            'destinations' => Destination::ordonnees()->get(),
            'scenes' => $this->scenes(),
        ]);
    }

    public function update(SaveExcursionRequest $request, Excursion $excursion): RedirectResponse
    {
        $data = $this->preparerAttributs($request, $excursion);

        $excursion->update($data);

        return redirect()
            ->route('admin.excursions.edit', $excursion)
            ->with('status', 'L’excursion « '.$excursion->nom.' » a été mise à jour.');
    }

    public function toggleActif(Excursion $excursion): RedirectResponse
    {
        $excursion->update(['actif' => ! $excursion->actif]);

        $etat = $excursion->actif ? 'publiée sur le site' : 'masquée (brouillon)';

        return back()->with('status', '« '.$excursion->nom.' » est maintenant '.$etat.'.');
    }

    public function destroy(Excursion $excursion): RedirectResponse
    {
        if ($excursion->reservations()->exists()) {
            return back()->with('error', 'Impossible de supprimer « '.$excursion->nom.' » car des réservations y sont rattachées. Vous pouvez la masquer à la place.');
        }

        $this->media->supprimerSiLocal($excursion->photo_url);

        foreach ($excursion->galeriePhotos() as $photo) {
            $this->media->supprimerSiLocal($photo['url']);
        }

        $nom = $excursion->nom;
        $excursion->delete();

        return redirect()
            ->route('admin.excursions.index')
            ->with('status', 'L’excursion « '.$nom.' » a été supprimée.');
    }

    /**
     * @return array<string, mixed>
     */
    private function preparerAttributs(SaveExcursionRequest $request, ?Excursion $excursion = null): array
    {
        $validated = $request->validated();

        $photoUrl = $excursion?->photo_url;

        if ($request->hasFile('photo_file')) {
            $this->media->supprimerSiLocal($excursion?->photo_url);
            $photoUrl = $this->media->enregistrerImage($request->file('photo_file'), 'excursions');
        } elseif (array_key_exists('photo_url', $validated)) {
            $nouvelleUrl = Excursion::urlPhoto($validated['photo_url']);

            if ($nouvelleUrl !== $excursion?->photo_url) {
                $this->media->supprimerSiLocal($excursion?->photo_url);
            }

            $photoUrl = $nouvelleUrl;
        }

        $galerie = $this->construireGalerie($request, $excursion);

        return [
            'nom' => $validated['nom'],
            'slug' => $validated['slug'],
            'resume' => $validated['resume'],
            'description' => $validated['description'],
            'duree' => $validated['duree'],
            'categorie' => $validated['categorie'],
            'region' => $validated['region'],
            'localisation' => $validated['localisation'] ?? null,
            'horaire_depart' => $validated['horaire_depart'] ?? null,
            'badge' => $validated['badge'] ?? null,
            'groupe_max' => (int) $validated['groupe_max'],
            'niveau' => $validated['niveau'] ?? null,
            'scene' => $validated['scene'] ?? null,
            'ordre' => (int) ($validated['ordre'] ?? 0),
            'actif' => (bool) $validated['actif'],
            'inclus' => $request->inclusList(),
            'photo_url' => $photoUrl,
            'photo_alt' => $validated['photo_alt'] ?? null,
            'galerie' => $galerie,
        ];
    }

    /**
     * @return array<int, array{url: string, legende: ?string}>
     */
    private function construireGalerie(SaveExcursionRequest $request, ?Excursion $excursion): array
    {
        $aSupprimer = array_flip((array) $request->input('galerie_supprimer', []));
        $galerie = [];

        foreach ((array) ($excursion?->galerie ?? []) as $entree) {
            $url = is_string($entree) ? $entree : ($entree['url'] ?? null);
            $legende = is_array($entree) ? ($entree['legende'] ?? null) : null;

            if (! is_string($url) || $url === '') {
                continue;
            }

            if (isset($aSupprimer[$url])) {
                $this->media->supprimerSiLocal($url);

                continue;
            }

            $entreePropre = [
                'url' => $url,
                'legende' => filled($legende) ? (string) $legende : null,
            ];

            if (is_array($entree)) {
                foreach (['auteur', 'licence', 'licence_url', 'source'] as $champCredit) {
                    if (filled($entree[$champCredit] ?? null)) {
                        $entreePropre[$champCredit] = (string) $entree[$champCredit];
                    }
                }
            }

            $galerie[] = $entreePropre;
        }

        foreach ((array) $request->file('galerie_files', []) as $fichier) {
            if ($fichier && $fichier->isValid()) {
                $galerie[] = [
                    'url' => $this->media->enregistrerImage($fichier, 'excursions/galerie'),
                    'legende' => null,
                ];
            }
        }

        $lignesUrls = preg_split('/\R+/', (string) $request->input('galerie_nouvelles_urls', '')) ?: [];
        foreach ($lignesUrls as $ligne) {
            $ligne = trim($ligne);
            if ($ligne === '') {
                continue;
            }

            [$urlBrute, $legende] = array_pad(explode('|', $ligne, 2), 2, null);
            $url = Excursion::urlPhoto($urlBrute);

            if ($url !== null) {
                $galerie[] = [
                    'url' => $url,
                    'legende' => filled($legende) ? trim((string) $legende) : null,
                ];
            }
        }

        return $galerie;
    }

    /**
     * @return array<string, string>
     */
    private function scenes(): array
    {
        return [
            'scene-goree' => 'Île de Gorée',
            'scene-lacrose' => 'Lac Rose',
            'scene-saloum' => 'Delta du Saloum',
            'scene-lompoul' => 'Désert de Lompoul',
            'scene-safari' => 'Safari & faune',
            'scene-saintlouis' => 'Saint-Louis',
            'scene-cap' => 'Côte & marché',
            'scene-hero' => 'Littoral sénégalais',
        ];
    }
}
