<?php

namespace Tests\Feature;

use App\Enums\CategorieExcursion;
use App\Enums\DureeExcursion;
use App\Models\Excursion;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LangueDetectionTest extends TestCase
{
    use RefreshDatabase;

    private function creerGoree(): Excursion
    {
        return Excursion::create([
            'nom' => 'Île de Gorée',
            'slug' => 'ile-de-goree',
            'region' => 'Dakar',
            'categorie' => CategorieExcursion::Culture,
            'duree' => DureeExcursion::Journee,
            'resume' => 'Traversée en chaloupe vers une île classée à l’UNESCO et visite de la Maison des Esclaves.',
            'description' => 'À une vingtaine de minutes de Dakar en chaloupe, Gorée est un haut lieu de mémoire de la traite négrière, inscrit au patrimoine mondial de l’UNESCO.',
            'localisation' => 'Île de Gorée, au large de Dakar',
            'inclus' => ['Guide accompagnateur', 'Traversée en chaloupe'],
            'groupe_max' => 12,
            'niveau' => 'Tous niveaux',
            'actif' => true,
        ]);
    }

    public function test_detecte_automatiquement_anglais_depuis_accept_language(): void
    {
        $this->creerGoree();

        $response = $this->withHeaders(['Accept-Language' => 'en-US,en;q=0.9,fr;q=0.5'])
            ->get('/');

        $response->assertOk()
            ->assertHeader('Content-Language', 'en')
            ->assertSee('<html lang="en">', false)
            ->assertSee('Hello, I’m')
            ->assertSee('Gorée Island')
            ->assertSee('Request a tour');
    }

    public function test_detecte_automatiquement_espagnol_italien_et_allemand(): void
    {
        $this->creerGoree();

        $this->withHeaders(['Accept-Language' => 'es-ES,es;q=0.9'])
            ->get('/')
            ->assertOk()
            ->assertHeader('Content-Language', 'es')
            ->assertSee('Hola, soy')
            ->assertSee('Isla de Gorée');

        $this->withHeaders(['Accept-Language' => 'it-IT,it;q=0.9'])
            ->get('/')
            ->assertOk()
            ->assertHeader('Content-Language', 'it')
            ->assertSee('Ciao, sono')
            ->assertSee('Isola di Gorée');

        $this->withHeaders(['Accept-Language' => 'de-DE,de;q=0.9'])
            ->get('/')
            ->assertOk()
            ->assertHeader('Content-Language', 'de')
            ->assertSee('Hallo, ich bin')
            ->assertSee('Insel Gorée');
    }

    public function test_respecte_ordre_preferences_et_repli_francais(): void
    {
        // Langue non supportée suivie d'anglais -> bascule sur anglais.
        $this->withHeaders(['Accept-Language' => 'pt-BR,pt;q=0.9,en-US;q=0.8'])
            ->get('/')
            ->assertOk()
            ->assertHeader('Content-Language', 'en');

        // Aucune langue supportée ou en-tête vide -> français par défaut.
        $this->withHeaders(['Accept-Language' => 'ja-JP,ja;q=0.9'])
            ->get('/')
            ->assertOk()
            ->assertHeader('Content-Language', 'fr')
            ->assertSee('Bonjour, moi c’est');

        $this->withHeaders(['Accept-Language' => ''])
            ->get('/')
            ->assertOk()
            ->assertHeader('Content-Language', 'fr')
            ->assertSee('Bonjour, moi c’est');
    }

    public function test_choix_manuel_prioritaire_puis_retour_automatique(): void
    {
        $this->creerGoree();

        // L'utilisateur a un navigateur en anglais mais choisit manuellement l'espagnol.
        $this->withHeaders(['Accept-Language' => 'en-US,en;q=0.9'])
            ->get('/langue/es?redirect=/excursions/ile-de-goree')
            ->assertRedirect('/excursions/ile-de-goree')
            ->assertCookie('baobab_locale', 'es');

        $this->withHeaders(['Accept-Language' => 'en-US,en;q=0.9'])
            ->get('/excursions/ile-de-goree')
            ->assertOk()
            ->assertHeader('Content-Language', 'es')
            ->assertSee('Isla de Gorée')
            ->assertSee('Solicitar esta excursión');

        // Retour au mode automatique -> retrouve la langue du navigateur (anglais).
        $this->withHeaders(['Accept-Language' => 'en-US,en;q=0.9'])
            ->get('/langue/auto?redirect=/')
            ->assertRedirect('/');

        $this->withHeaders(['Accept-Language' => 'en-US,en;q=0.9'])
            ->get('/')
            ->assertOk()
            ->assertHeader('Content-Language', 'en')
            ->assertSee('Hello, I’m');
    }

    public function test_langue_invalide_retourne_404_et_admin_reste_en_francais(): void
    {
        $this->get('/langue/zz')->assertNotFound();

        $this->withHeaders(['Accept-Language' => 'en-US,en;q=0.9'])
            ->get('/admin/login')
            ->assertOk()
            ->assertSee('Connexion à votre espace');
    }
}
