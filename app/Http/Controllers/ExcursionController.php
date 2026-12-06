<?php

namespace App\Http\Controllers;

use App\Contracts\ExcursionRepositoryInterface;
use App\Enums\TriExcursion;
use App\Http\Requests\FiltreExcursionRequest;
use App\Http\Resources\ExcursionResource;

class ExcursionController extends Controller
{
    public function __construct(private readonly ExcursionRepositoryInterface $excursions) {}

    public function index(FiltreExcursionRequest $request)
    {
        return $this->construireCatalogue($request, 'home');
    }

    public function catalogue(FiltreExcursionRequest $request)
    {
        return $this->construireCatalogue($request, 'excursions.index');
    }

    private function construireCatalogue(FiltreExcursionRequest $request, string $vue)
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

        if ($vue === 'excursions.index') {
            return view('excursions.index', [
                'excursions' => $excursions,
                'filtres' => $filtres,
                'options' => $this->optionsCatalogue(),
            ]);
        }

        $options = $this->optionsCatalogue();

        return view($vue, [
            'excursions' => $excursions,
            'filtres' => $filtres,
            'options' => $options,
            'statistiques' => $this->excursions->statistiques(),
            'catalogueJson' => ExcursionResource::collection($this->excursions->catalogueComplet())->toArray($request),
            'prochainDepart' => $this->excursions->prochainDepart(),
            'agence' => config('teranga.agence'),
        ]);
    }

    private function optionsCatalogue(): array
    {
        $options = $this->excursions->optionsFiltres();
        $ordreRegions = array_keys(config('teranga.regions', []));
        usort($options['regions'], function (array $a, array $b) use ($ordreRegions): int {
            $positionA = array_search($a['valeur'], $ordreRegions, true);
            $positionB = array_search($b['valeur'], $ordreRegions, true);

            return ($positionA === false ? PHP_INT_MAX : $positionA)
                <=> ($positionB === false ? PHP_INT_MAX : $positionB)
                ?: strcmp($a['valeur'], $b['valeur']);
        });

        $options['regions'] = array_map(function (array $region): array {
            $meta = config('teranga.regions.'.$region['valeur'], []);

            return [
                'valeur' => $region['valeur'],
                'total' => $region['total'],
                'scene' => $meta['scene'] ?? 'scene-hero',
                'accroche' => $meta['accroche'] ?? 'Excursions au départ de '.$region['valeur'],
                'couleur' => $meta['couleur'] ?? '#1F5C60',
                'photo' => $meta['photo'] ?? null,
                'photo_alt' => $meta['photo_alt'] ?? $region['valeur'],
            ];
        }, $options['regions']);
        $options['tris'] = TriExcursion::options();

        return $options;
    }

    public function organisation()
    {
        return view('pages.organisation');
    }

    public function avis()
    {
        return view('pages.avis', ['statistiques' => $this->excursions->statistiques()]);
    }

    public function contact()
    {
        return view('pages.contact', ['agence' => config('teranga.agence')]);
    }

    public function show(string $slug)
    {
        $excursion = $this->excursions->trouverActiveParSlug($slug);

        abort_if($excursion === null, 404);

        $similaires = $this->excursions->similaires($excursion, 3);

        return view('excursions.show', compact('excursion', 'similaires'));
    }
}
