<?php

namespace Tests\Feature;

use App\Enums\CategorieExcursion;
use App\Enums\DureeExcursion;
use App\Models\Excursion;
use App\Models\GaleriePhoto;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PagesEtExcursionsTest extends TestCase
{
    use RefreshDatabase;

    public function test_la_page_catalogue_excursions_filtre_et_borne_les_pages_hors_limites(): void
    {
        Excursion::factory()->count(8)->create([
            'categorie' => CategorieExcursion::Culture,
            'duree' => DureeExcursion::Journee,
        ]);

        $response = $this->get('/excursions?categorie=culture&page=99');

        $response->assertOk();
        $response->assertViewHas('excursions', fn ($excursions) => $excursions->currentPage() === 2);
    }

    public function test_la_fiche_excursion_affiche_le_detail_et_les_similaires(): void
    {
        $principale = Excursion::factory()->create([
            'nom' => 'Île de Gorée',
            'slug' => 'ile-de-goree',
            'categorie' => CategorieExcursion::Culture,
            'region' => 'Dakar',
            'ordre' => 1,
        ]);

        $similaire = Excursion::factory()->create([
            'nom' => 'Dakar historique',
            'slug' => 'dakar-historique',
            'categorie' => CategorieExcursion::Culture,
            'region' => 'Dakar',
            'ordre' => 2,
        ]);

        $response = $this->get('/excursions/'.$principale->slug);

        $response->assertOk();
        $response->assertSee('Île de Gorée');
        $response->assertSee($similaire->nom);
    }

    public function test_une_excursion_inactive_ou_inexistante_renvoie_404(): void
    {
        $inactive = Excursion::factory()->inactive()->create(['slug' => 'sortie-archivee']);

        $this->get('/excursions/'.$inactive->slug)->assertNotFound();
        $this->get('/excursions/introuvable')->assertNotFound();
    }

    public function test_les_pages_statiques_et_le_healthcheck_repondent_200(): void
    {
        Excursion::factory()->create();

        $this->get('/organisation')->assertOk()->assertSee('Un guide local');
        $this->get('/galerie')->assertOk()->assertSee('Les sorties en images');
        $this->get('/avis')->assertOk()->assertSee('Avis voyageurs');
        $this->get('/contact')->assertOk()->assertSee('Parlons de votre prochaine sortie');
        $this->get('/up')->assertOk();
    }

    public function test_la_page_galerie_et_l_accueil_affichent_les_photos_actives_et_filtrent_par_categorie(): void
    {
        Excursion::factory()->create();
        GaleriePhoto::factory()->create(['titre' => 'Dunes de Lompoul', 'categorie' => 'Aventure', 'actif' => true]);
        GaleriePhoto::factory()->create(['titre' => 'Ruelles de Gorée', 'categorie' => 'Culture', 'actif' => true]);
        GaleriePhoto::factory()->create(['titre' => 'Photo masquée', 'categorie' => 'Culture', 'actif' => false]);

        $this->get('/')->assertOk()->assertSee('Dunes de Lompoul')->assertDontSee('Photo masquée');
        $this->get('/galerie?categorie=Culture')
            ->assertOk()
            ->assertSee('Ruelles de Gorée')
            ->assertDontSee('Dunes de Lompoul')
            ->assertDontSee('Photo masquée');
    }
}
