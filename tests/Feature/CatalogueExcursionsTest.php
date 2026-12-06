<?php

namespace Tests\Feature;

use App\Enums\CategorieExcursion;
use App\Enums\DureeExcursion;
use App\Models\Excursion;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CatalogueExcursionsTest extends TestCase
{
    use RefreshDatabase;

    private function creerCatalogue(): void
    {
        Excursion::factory()->create([
            'nom' => 'Île de Gorée',
            'slug' => 'ile-de-goree',
            'categorie' => CategorieExcursion::Culture,
            'duree' => DureeExcursion::Journee,
            'region' => 'Dakar',
            'ordre' => 1,
        ]);

        Excursion::factory()->create([
            'nom' => 'Réserve de Bandia',
            'slug' => 'reserve-de-bandia',
            'categorie' => CategorieExcursion::Nature,
            'duree' => DureeExcursion::DemiJournee,
            'region' => 'Thiès',
            'ordre' => 2,
        ]);

        Excursion::factory()->create([
            'nom' => 'Désert de Lompoul',
            'slug' => 'desert-de-lompoul',
            'categorie' => CategorieExcursion::Aventure,
            'duree' => DureeExcursion::PlusieursJours,
            'region' => 'Louga',
            'ordre' => 3,
        ]);
    }

    public function test_la_page_accueil_affiche_le_catalogue_pagine(): void
    {
        $this->creerCatalogue();

        $response = $this->get('/');

        $response->assertOk();
        $response->assertViewHas('excursions', fn ($excursions) => $excursions->total() === 3);
        $response->assertSee('Île de Gorée');
    }

    public function test_le_filtre_par_categorie_limite_les_resultats(): void
    {
        $this->creerCatalogue();

        $response = $this->get('/?categorie=culture');

        $response->assertOk();
        $response->assertViewHas('excursions', fn ($excursions) => $excursions->total() === 1);
        $response->assertSee('Île de Gorée');
        // Le catalogue complet reste présent dans le JSON utilisé par les filtres
        // côté client ; on vérifie donc l'absence de la carte visible.
        $response->assertDontSee('<h3>Réserve de Bandia</h3>', false);
    }

    public function test_la_recherche_ignore_les_accents_et_la_casse(): void
    {
        $this->creerCatalogue();

        $response = $this->get('/?q=goree');

        $response->assertOk();
        $response->assertViewHas('excursions', fn ($excursions) => $excursions->total() === 1);
        $response->assertSee('Île de Gorée');
    }

    public function test_le_tri_par_nom_place_les_excursions_dans_l_ordre_alphabetique(): void
    {
        $this->creerCatalogue();

        $response = $this->get('/?tri=nom');

        $response->assertOk();
        $response->assertViewHas('excursions', function ($excursions) {
            return $excursions->first()->slug === 'desert-de-lompoul'
                && $excursions->last()->slug === 'reserve-de-bandia';
        });
    }

    public function test_le_filtre_favoris_est_borne_aux_slugs_transmis(): void
    {
        $this->creerCatalogue();

        $response = $this->get('/?favoris=ile-de-goree');

        $response->assertOk();
        $response->assertViewHas('excursions', fn ($excursions) => $excursions->total() === 1);
        $response->assertSee('Île de Gorée');
    }

    public function test_la_requete_partielle_ne_renvoie_que_le_fragment_resultats(): void
    {
        $this->creerCatalogue();

        $response = $this->get('/', ['X-Partial' => 'results']);

        $response->assertOk();
        $response->assertSee('id="resultats"', false);
        $response->assertDontSee('<html', false);
    }

    public function test_les_donnees_de_filtre_viennent_de_la_base(): void
    {
        $this->creerCatalogue();

        $response = $this->get('/');

        $response->assertViewHas('options', function (array $options) {
            return $options['total'] === 3
                && $options['regions'][0]['valeur'] === 'Dakar'
                && collect($options['categories'])->firstWhere('valeur', 'culture')['total'] === 1;
        });
    }
}
