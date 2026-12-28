<?php

namespace Tests\Feature;

use App\Enums\CategorieExcursion;
use App\Enums\DureeExcursion;
use App\Models\Excursion;
use App\Models\GaleriePhoto;
use Database\Seeders\ExcursionSeeder;
use Database\Seeders\GaleriePhotoSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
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

        DB::flushQueryLog();
        DB::enableQueryLog();
        $this->get('/up')->assertOk();
        $this->assertCount(0, DB::getQueryLog(), '/up ne doit faire aucune requête DB (préserve le quota Neon).');
        DB::disableQueryLog();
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

    public function test_le_seeder_ne_garde_que_les_8_lieux_actifs_gere_sans_photo_sans_note_et_affiche_les_credits(): void
    {
        $ancien = Excursion::factory()->create([
            'slug' => 'desert-de-lompoul',
            'nom' => 'Désert de Lompoul',
            'actif' => true,
        ]);
        $ngueniene = Excursion::factory()->create([
            'slug' => 'marche-de-ngueniene',
            'nom' => 'Marché de Ngueniène',
            'actif' => true,
        ]);

        $this->seed(ExcursionSeeder::class);

        // Les anciens lieux (dont Ngueniène) sont désactivés sans être supprimés.
        $this->assertDatabaseHas('excursions', ['id' => $ancien->id, 'actif' => false]);
        $this->assertDatabaseHas('excursions', ['id' => $ngueniene->id, 'actif' => false]);
        $this->assertSame(8, Excursion::actif()->count());

        // Les lieux inactifs n'apparaissent plus sur les listes ni sur leur fiche.
        $this->get('/excursions')
            ->assertOk()
            ->assertDontSee('Désert de Lompoul')
            ->assertDontSee('Marché de Ngueniène')
            ->assertSee('Île de Gorée');
        $this->get('/excursions/desert-de-lompoul')->assertNotFound();
        $this->get('/excursions/marche-de-ngueniene')->assertNotFound();

        // Aucune note inventée et 2 vraies photos Wikimedia + crédits sur le Monument de la Renaissance.
        $monument = Excursion::where('slug', 'monument-de-la-renaissance-africaine')->firstOrFail();
        $this->assertNull($monument->note);
        $this->assertSame(0, $monument->avis_count);
        $this->assertNotNull($monument->photo);
        $this->assertCount(2, $monument->creditsPhotos());

        $this->get('/excursions/monument-de-la-renaissance-africaine')
            ->assertOk()
            ->assertSee('Monument de la Renaissance africaine')
            ->assertSee('Crédits photos')
            ->assertSee('Gromane')
            ->assertSee('Richard N Horne')
            ->assertDontSee('0,0 / 5');

        // Une excursion sans photo reste gérée proprement sans image inventée.
        $sansPhoto = Excursion::factory()->create([
            'slug' => 'lieu-sans-photo',
            'nom' => 'Lieu sans photo',
            'photo_url' => null,
            'note' => null,
            'avis_count' => 0,
            'actif' => true,
        ]);
        $this->assertNull($sansPhoto->photo);
        $this->get('/excursions/lieu-sans-photo')->assertOk()->assertSee('Photos du lieu à venir')->assertDontSee('0,0 / 5');

        // Les crédits photos (auteur, licence, lien source) sont affichés sur les fiches avec photos.
        $this->get('/excursions/ile-de-goree')
            ->assertOk()
            ->assertSee('Crédits photos')
            ->assertSee('Issiaga0')
            ->assertSee('CC BY-SA 4.0')
            ->assertSee('https://commons.wikimedia.org/wiki/File:', false);
    }

    public function test_la_galerie_reelle_respecte_les_dimensions_des_photos_locales(): void
    {
        $this->seed(GaleriePhotoSeeder::class);

        $photos = GaleriePhoto::actif()->ordonnees()->get();
        $this->assertCount(10, $photos);

        foreach ($photos as $photo) {
            $dim = $photo->dimensions();
            $this->assertNotNull($dim);
            $this->assertGreaterThan(0, $dim['width']);
            $this->assertGreaterThan(0, $dim['height']);
        }

        $pano = $photos->firstWhere('photo_url', '/photo/galerie/idy-dejeuner-parasols-plage.jpg');
        $this->assertSame('panoramique', $pano?->orientation());

        $portrait = $photos->firstWhere('photo_url', '/photo/galerie/idy-guide-marche-sourire.jpg');
        $this->assertSame('portrait-haut', $portrait?->orientation());

        $this->get('/galerie')
            ->assertOk()
            ->assertSee('galerie-masonry', false)
            ->assertSee('galerie-card-pano', false)
            ->assertSee('/photo/galerie/idy-groupe-plage-pirogues.jpg', false);
    }
}
