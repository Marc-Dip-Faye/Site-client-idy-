<?php

namespace App\Http\Controllers;

use App\Contracts\ExcursionRepositoryInterface;
use App\Enums\TriExcursion;
use App\Http\Requests\FiltreExcursionRequest;
use App\Models\Avis;
use App\Models\Destination;
use App\Models\Excursion;
use App\Models\GaleriePhoto;
use App\Models\Parametre;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Response;
use Illuminate\Support\Collection;

class ExcursionController extends Controller
{
    public function __construct(private readonly ExcursionRepositoryInterface $excursions) {}

    public function index(FiltreExcursionRequest $request): View|Response
    {
        return $this->construireCatalogue($request, 'home');
    }

    public function catalogue(FiltreExcursionRequest $request): View|Response
    {
        return $this->construireCatalogue($request, 'excursions.index');
    }

    private function construireCatalogue(FiltreExcursionRequest $request, string $vue): View|Response
    {
        $filtres = $request->toFiltres();
        $parPage = (int) config('teranga.catalogue.par_page');

        $excursions = $this->excursions->paginerActives($filtres, $parPage)->onEachSide(1);

        if ($request->header('X-Partial') === 'results') {
            return response()->view('partials.excursions.results', [
                'excursions' => $excursions,
                'filtres' => $filtres,
            ]);
        }

        $options = $this->optionsCatalogue();

        if ($vue === 'excursions.index') {
            return view('excursions.index', [
                'excursions' => $excursions,
                'filtres' => $filtres,
                'options' => $options,
            ]);
        }

        return view($vue, [
            'excursions' => $excursions,
            'filtres' => $filtres,
            'options' => $options,
            'statistiques' => $this->excursions->statistiques(),
            'galerie' => GaleriePhoto::actif()->ordonnees()->take(6)->get(),
            'totalGalerie' => GaleriePhoto::actif()->count(),
            'avis' => $this->avisPublics(6),
            'agence' => Parametre::agence(),
        ]);
    }

    private function optionsCatalogue(): array
    {
        $options = $this->excursions->optionsFiltres();
        $toutesDestinations = Destination::ordonnees()->get()->keyBy('nom');
        $ordreConfig = array_keys(config('teranga.regions', []));

        // Exclut les lieux explicitement masqués par Idy dans l'administration.
        $regionsVisibles = array_values(array_filter(
            $options['regions'],
            static function (array $region) use ($toutesDestinations): bool {
                $destination = $toutesDestinations->get($region['valeur']);

                return $destination === null || $destination->actif;
            }
        ));

        usort($regionsVisibles, function (array $a, array $b) use ($toutesDestinations, $ordreConfig): int {
            $destA = $toutesDestinations->get($a['valeur']);
            $destB = $toutesDestinations->get($b['valeur']);

            $ordreA = $destA?->ordre ?? (($posA = array_search($a['valeur'], $ordreConfig, true)) === false ? PHP_INT_MAX : $posA);
            $ordreB = $destB?->ordre ?? (($posB = array_search($b['valeur'], $ordreConfig, true)) === false ? PHP_INT_MAX : $posB);

            return $ordreA <=> $ordreB ?: strcmp($a['valeur'], $b['valeur']);
        });

        $options['regions'] = array_map(function (array $region) use ($toutesDestinations): array {
            $destination = $toutesDestinations->get($region['valeur']);
            $meta = config('teranga.regions.'.$region['valeur'], []);
            $photo = $destination?->photo ?? ($meta['photo'] ?? null);

            $accrocheBrute = $destination?->accroche ?? ($meta['accroche'] ?? null);

            return [
                'valeur' => $region['valeur'],
                'total' => $region['total'],
                'scene' => $destination?->scene ?? ($meta['scene'] ?? 'scene-hero'),
                'accroche' => $accrocheBrute !== null ? __($accrocheBrute) : __('Excursions au départ de :region', ['region' => $region['valeur']]),
                'couleur' => $destination?->couleur ?? ($meta['couleur'] ?? '#1F5C60'),
                'photo' => Excursion::optimiserUrlPhoto($photo, 1200),
                'photo_medium' => Excursion::optimiserUrlPhoto($photo, 640),
                'photo_thumb' => Excursion::optimiserUrlPhoto($photo, 320),
                'photo_alt' => __($destination?->texteAlternatifPhoto() ?? ($meta['photo_alt'] ?? $region['valeur'])),
            ];
        }, $regionsVisibles);
        $options['tris'] = TriExcursion::options();

        return $options;
    }

    public function organisation(): View
    {
        return view('pages.organisation', [
            'agence' => Parametre::agence(),
        ]);
    }

    public function avis(): View
    {
        return view('pages.avis', [
            'statistiques' => $this->excursions->statistiques(),
            'avis' => $this->avisPublics(),
            'catalogue' => $this->excursions->catalogueComplet(),
        ]);
    }

    public function contact(): View
    {
        return view('pages.contact', [
            'agence' => Parametre::agence(),
        ]);
    }

    public function show(string $slug): View
    {
        $excursion = $this->excursions->trouverActiveParSlug($slug);

        abort_if($excursion === null, 404);

        $similaires = $this->excursions->similaires($excursion, 3);
        $avisExcursion = $excursion->avis()->publies()->latest()->take(6)->get();
        $agence = Parametre::agence();

        return view('excursions.show', compact('excursion', 'similaires', 'avisExcursion', 'agence'));
    }

    /**
     * @return Collection<int, array{nom: string, ville: ?string, lieu: string, note: int, couleur: string, texte: string, date: ?string}>
     */
    private function avisPublics(?int $limite = null): Collection
    {
        $query = Avis::publies()->with('excursion:id,nom,slug')->latest();

        if ($limite !== null) {
            $query->take($limite);
        }

        $rows = $query->get();

        if ($rows->isNotEmpty() || Avis::query()->exists()) {
            return $rows->map(fn (Avis $avis): array => [
                'nom' => $avis->nom,
                'ville' => $avis->ville,
                'lieu' => $avis->excursion?->nom ?? 'Excursion au Sénégal',
                'note' => $avis->note,
                'couleur' => $avis->couleurAvatar(),
                'texte' => $avis->commentaire,
                'date' => $avis->created_at?->diffForHumans(),
            ]);
        }

        return collect(config('teranga.avis', []))
            ->when($limite !== null, fn (Collection $c) => $c->take($limite))
            ->map(fn (array $item): array => [
                'nom' => $item['nom'],
                'ville' => $item['ville'] ?? null,
                'lieu' => $item['lieu'] ?? 'Sénégal',
                'note' => (int) ($item['note'] ?? 5),
                'couleur' => $item['couleur'] ?? '#1F5C60',
                'texte' => $item['texte'],
                'date' => null,
            ]);
    }
}
