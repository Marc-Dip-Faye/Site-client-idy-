<?php

namespace App\Contracts;

use App\DTO\FiltresExcursionData;
use App\Models\Excursion;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;

interface ExcursionRepositoryInterface
{
    public function toutesActives(): Collection;

    public function trouverActiveParSlug(string $slug): ?Excursion;

    public function paginerActives(FiltresExcursionData $filtres, int $parPage): LengthAwarePaginator;

    public function optionsFiltres(): array;

    public function statistiques(): array;

    public function catalogueComplet(): Collection;

    public function similaires(Excursion $excursion, int $limite = 3): Collection;

    public function prochainDepart(): ?Excursion;
}
