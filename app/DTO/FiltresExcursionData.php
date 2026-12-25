<?php

namespace App\DTO;

use App\Enums\CategorieExcursion;
use App\Enums\DureeExcursion;
use App\Enums\TriExcursion;

final readonly class FiltresExcursionData
{
    /**
     * @param  array<int, string>|null  $favoris  null = mode favoris inactif, [] = mode favoris sans résultat
     */
    public function __construct(
        public ?string $q,
        public ?DureeExcursion $duree,
        public ?CategorieExcursion $categorie,
        public ?string $region,
        public TriExcursion $tri,
        public ?array $favoris = null,
    ) {}

    public static function fromArray(array $data): self
    {
        $q = isset($data['q']) ? mb_substr(trim((string) $data['q']), 0, 80) : '';
        $region = isset($data['region']) ? trim((string) $data['region']) : '';
        $tri = TriExcursion::tryFrom((string) ($data['tri'] ?? '')) ?? TriExcursion::Pertinence;

        $favoris = null;

        if (array_key_exists('favoris', $data)) {
            $favoris = [];

            foreach (explode(',', (string) $data['favoris']) as $slug) {
                $slug = trim($slug);

                if ($slug !== '' && preg_match('/^[a-z0-9\-]+$/', $slug) === 1) {
                    $favoris[] = $slug;
                }
            }

            $favoris = array_slice(array_values(array_unique($favoris)), 0, 60);
        }

        return new self(
            q: $q !== '' ? $q : null,
            duree: DureeExcursion::tryFrom((string) ($data['duree'] ?? '')),
            categorie: CategorieExcursion::tryFrom((string) ($data['categorie'] ?? '')),
            region: $region !== '' ? $region : null,
            tri: $tri,
            favoris: $favoris,
        );
    }

    public function aDesFiltres(): bool
    {
        return $this->q !== null
            || $this->duree !== null
            || $this->categorie !== null
            || $this->region !== null
            || $this->favoris !== null;
    }
}
