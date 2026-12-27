<?php

namespace App\Repositories;

use App\Contracts\ExcursionRepositoryInterface;
use App\DTO\FiltresExcursionData;
use App\Enums\CategorieExcursion;
use App\Enums\DureeExcursion;
use App\Models\Avis;
use App\Models\Excursion;
use App\Support\CatalogueCache;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\Cache;

final class EloquentExcursionRepository implements ExcursionRepositoryInterface
{
    public function trouverActiveParSlug(string $slug): ?Excursion
    {
        return Excursion::actif()->where('slug', $slug)->first();
    }

    public function paginerActives(FiltresExcursionData $filtres, int $parPage): LengthAwarePaginator
    {
        $query = $this->requeteFiltree($filtres);

        $filtres->tri->appliquer($query);

        $paginator = $query->paginate($parPage)->withQueryString();

        if ($paginator->lastPage() > 0 && $paginator->currentPage() > $paginator->lastPage()) {
            $paginator = $query->paginate($parPage, ['*'], 'page', $paginator->lastPage())->withQueryString();
        }

        return $paginator;
    }

    public function optionsFiltres(): array
    {
        return Cache::remember(CatalogueCache::optionsFiltresKey(), 600, function (): array {
            $categories = Excursion::actif()->toBase()
                ->selectRaw('categorie, count(*) as total')
                ->groupBy('categorie')
                ->pluck('total', 'categorie');

            $durees = Excursion::actif()->toBase()
                ->selectRaw('duree, count(*) as total')
                ->groupBy('duree')
                ->pluck('total', 'duree');

            $regions = Excursion::actif()->toBase()
                ->selectRaw('region, count(*) as total')
                ->groupBy('region')
                ->orderBy('region')
                ->pluck('total', 'region');

            return [
                'regions' => $regions->map(fn ($total, $region) => [
                    'valeur' => (string) $region,
                    'total' => (int) $total,
                ])->values()->all(),
                'categories' => array_map(fn (CategorieExcursion $categorie) => [
                    'valeur' => $categorie->value,
                    'libelle' => $categorie->label(),
                    'nom_court' => $categorie->nomCourt(),
                    'couleur' => $categorie->couleur(),
                    'teinte' => $categorie->teinte(),
                    'icone' => $categorie->icone(),
                    'total' => (int) ($categories[$categorie->value] ?? 0),
                ], CategorieExcursion::cases()),
                'durees' => array_map(fn (DureeExcursion $duree) => [
                    'valeur' => $duree->value,
                    'libelle' => $duree->label(),
                    'total' => (int) ($durees[$duree->value] ?? 0),
                ], DureeExcursion::cases()),
                'total' => (int) $regions->sum(),
            ];
        });
    }

    public function statistiques(): array
    {
        return Cache::remember(CatalogueCache::statistiquesKey(), 600, function (): array {
            $agregat = Excursion::actif()->toBase()
                ->selectRaw('count(*) as total, coalesce(sum(avis_count), 0) as avis, coalesce(sum(note * avis_count), 0) as note_ponderee')
                ->first();

            $avisStats = Avis::publies()->toBase()
                ->selectRaw('count(*) as total, coalesce(avg(note), 0) as moyenne')
                ->first();

            $avisPublics = (int) ($avisStats->total ?? 0);
            $avis = $avisPublics > 0 ? $avisPublics : (int) ($agregat->avis ?? 0);
            $noteMoyenne = $avisPublics > 0
                ? round((float) ($avisStats->moyenne ?? 0), 1)
                : ($avis > 0 ? round(((float) $agregat->note_ponderee) / $avis, 1) : 0.0);

            $notes = Excursion::actif()->toBase()
                ->selectRaw('categorie, avg(note) as moyenne')
                ->groupBy('categorie')
                ->pluck('moyenne', 'categorie');

            $categories = array_map(function (CategorieExcursion $categorie) use ($notes) {
                $note = round((float) $notes->get($categorie->value, 0), 1);

                return [
                    'valeur' => $categorie->value,
                    'nom_court' => $categorie->nomCourt(),
                    'couleur' => $categorie->couleur(),
                    'note' => $note,
                    'largeur' => (int) round($note * 20),
                ];
            }, CategorieExcursion::cases());

            return [
                'excursions' => (int) ($agregat->total ?? 0),
                'regions' => (int) Excursion::actif()->distinct()->count('region'),
                'note_moyenne' => $noteMoyenne,
                'avis' => $avis,
                'categories' => $categories,
            ];
        });
    }

    public function catalogueComplet(): Collection
    {
        return Excursion::actif()->ordonnees()->orderBy('nom')->get();
    }

    public function similaires(Excursion $excursion, int $limite = 3): Collection
    {
        return Excursion::actif()
            ->whereKeyNot($excursion->getKey())
            ->where(function (Builder $query) use ($excursion) {
                $query->where('categorie', $excursion->categorie)
                    ->orWhere('region', $excursion->region);
            })
            ->ordonnees()
            ->limit($limite)
            ->get();
    }

    private function requeteFiltree(FiltresExcursionData $filtres): Builder
    {
        $query = Excursion::actif();

        if ($filtres->q !== null) {
            $query->recherche($filtres->q);
        }

        if ($filtres->duree !== null) {
            $query->deDuree($filtres->duree);
        }

        if ($filtres->categorie !== null) {
            $query->deCategorie($filtres->categorie);
        }

        if ($filtres->region !== null) {
            $query->deRegion($filtres->region);
        }

        if ($filtres->favoris !== null) {
            $query->whereIn('slug', $filtres->favoris);
        }

        return $query;
    }
}
