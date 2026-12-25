<?php

namespace Tests\Feature;

use App\Enums\CategorieExcursion;
use App\Enums\DureeExcursion;
use App\Enums\StatutReservation;
use App\Models\Avis;
use App\Models\Destination;
use App\Models\Excursion;
use App\Models\GaleriePhoto;
use App\Models\Parametre;
use App\Models\Reservation;
use App\Models\User;
use App\Notifications\ReservationAnnulee;
use App\Notifications\ReservationConfirmee;
use App\Services\MailConfigService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Notifications\AnonymousNotifiable;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminPanelTest extends TestCase
{
    use RefreshDatabase;

    private function fausseImage(string $nom = 'photo.png'): UploadedFile
    {
        $png = base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42mNk+M9QDwADhgGAWjR9awAAAABJRU5ErkJggg==');

        return UploadedFile::fake()->createWithContent($nom, $png);
    }

    private function creerAdmin(): User
    {
        return User::factory()->create([
            'name' => 'Idy',
            'email' => 'idy@gmail.com',
            'password' => Hash::make('idy@marc2026'),
        ]);
    }

    public function test_un_visiteur_non_connecte_est_redirige_vers_admin_login(): void
    {
        $this->get('/admin')->assertRedirect('/admin/login');
        $this->get('/admin/excursions')->assertRedirect('/admin/login');
    }

    public function test_idy_peut_se_connecter_et_acceder_au_tableau_de_bord(): void
    {
        $this->creerAdmin();

        $this->post('/admin/login', [
            'email' => 'idy@gmail.com',
            'password' => 'mauvais-mot-de-passe',
        ])->assertSessionHasErrors('email');

        $this->post('/admin/login', [
            'email' => 'idy@gmail.com',
            'password' => 'idy@marc2026',
        ])->assertRedirect(route('admin.dashboard'));

        $this->get('/admin')->assertOk()->assertSee('Tableau de bord');

        $this->post('/admin/logout')->assertRedirect(route('admin.login'));
        $this->assertGuest();
    }

    public function test_toutes_les_pages_de_l_espace_admin_s_affichent_sans_erreur(): void
    {
        $admin = $this->creerAdmin();
        $excursion = Excursion::factory()->create([
            'slug' => 'ile-de-goree',
            'galerie' => [['url' => 'https://example.com/photo.jpg', 'legende' => 'Vue']],
        ]);
        $destination = Destination::factory()->create();
        Reservation::factory()->create(['excursion_id' => $excursion->id]);
        Avis::factory()->create(['excursion_id' => $excursion->id]);

        $this->actingAs($admin)->get('/admin')->assertOk();
        $this->actingAs($admin)->get('/admin/excursions')->assertOk();
        $this->actingAs($admin)->get('/admin/excursions/create')->assertOk()->assertSee('Nouvelle excursion');
        $this->actingAs($admin)->get(route('admin.excursions.edit', $excursion))->assertOk()->assertSee($excursion->nom);
        $this->actingAs($admin)->get('/admin/destinations')->assertOk();
        $this->actingAs($admin)->get('/admin/destinations/create')->assertOk();
        $this->actingAs($admin)->get(route('admin.destinations.edit', $destination))->assertOk();
        $this->actingAs($admin)->get('/admin/reservations')->assertOk();
        $this->actingAs($admin)->get('/admin/avis')->assertOk();
        $this->actingAs($admin)->get('/admin/galerie')->assertOk();
        $this->actingAs($admin)->get('/admin/parametres')->assertOk();
    }

    public function test_idy_peut_ajouter_modifier_masquer_et_supprimer_des_photos_galerie(): void
    {
        Storage::fake('public');
        $admin = $this->creerAdmin();

        $this->actingAs($admin)->post('/admin/galerie', [
            'titre' => 'Pirogue au Saloum',
            'lieu' => 'Delta du Saloum',
            'categorie' => 'Nature',
            'legende' => 'Coucher de soleil dans la mangrove',
            'actif' => '1',
            'photo_files' => [$this->fausseImage('saloum1.png'), $this->fausseImage('saloum2.png')],
        ])->assertRedirect(route('admin.galerie.index'));

        $this->assertDatabaseCount('galerie_photos', 2);
        $photo = GaleriePhoto::firstOrFail();
        $this->assertStringStartsWith('/storage/galerie/', $photo->photo_url);

        $this->actingAs($admin)->get(route('admin.galerie.edit', $photo))->assertOk();

        $this->actingAs($admin)->patch(route('admin.galerie.toggle', $photo))->assertRedirect();
        $this->assertFalse($photo->fresh()->actif);

        $this->actingAs($admin)->delete(route('admin.galerie.destroy', $photo))->assertRedirect(route('admin.galerie.index'));
        $this->assertDatabaseMissing('galerie_photos', ['id' => $photo->id]);
    }

    public function test_idy_peut_creer_une_excursion_avec_upload_images_sans_pouvoir_forger_la_note(): void
    {
        Storage::fake('public');
        $admin = $this->creerAdmin();
        Destination::factory()->create(['nom' => 'Casamance']);

        // Refus si le lieu n'existe pas encore dans destinations.
        $this->actingAs($admin)->post('/admin/excursions', [
            'nom' => 'Cap Skirring',
            'region' => 'Lieu Inexistant',
            'categorie' => CategorieExcursion::Nature->value,
            'duree' => DureeExcursion::PlusieursJours->value,
            'resume' => 'Plages dorées et rizières de Casamance.',
            'description' => 'Un séjour complet entre océan et villages diola.',
            'groupe_max' => 8,
            'actif' => '1',
        ])->assertSessionHasErrors('region');

        $response = $this->actingAs($admin)->post('/admin/excursions', [
            'nom' => 'Cap Skirring',
            'region' => 'Casamance',
            'categorie' => CategorieExcursion::Nature->value,
            'duree' => DureeExcursion::PlusieursJours->value,
            'resume' => 'Plages dorées et rizières de Casamance.',
            'description' => 'Un séjour complet entre océan et villages diola.',
            'groupe_max' => 8,
            'inclus_texte' => "Transport\nGuide\nHébergement",
            'actif' => '1',
            'note' => 5.0,
            'avis_count' => 999,
            'photo_file' => $this->fausseImage('cap.png'),
            'galerie_files' => [$this->fausseImage('plage.png')],
        ]);

        $excursion = Excursion::where('slug', 'cap-skirring')->first();
        $this->assertNotNull($excursion);
        $response->assertRedirect(route('admin.excursions.edit', $excursion));

        $this->assertSame(['Transport', 'Guide', 'Hébergement'], $excursion->inclus);
        $this->assertStringStartsWith('/storage/excursions/', (string) $excursion->photo_url);
        $this->assertCount(1, $excursion->galeriePhotos());
        // Les notes viennent exclusivement du public.
        $this->assertSame(0.0, (float) $excursion->note);
        $this->assertSame(0, $excursion->avis_count);
    }

    public function test_une_excursion_avec_reservations_ne_peut_pas_etre_supprimee(): void
    {
        $admin = $this->creerAdmin();
        $excursion = Excursion::factory()->create(['slug' => 'ile-de-goree']);
        Reservation::factory()->create(['excursion_id' => $excursion->id]);

        $this->actingAs($admin)
            ->delete(route('admin.excursions.destroy', $excursion))
            ->assertRedirect()
            ->assertSessionHas('error');

        $this->assertDatabaseHas('excursions', ['id' => $excursion->id]);
    }

    public function test_idy_peut_gerer_les_destinations_et_renommer_une_region(): void
    {
        Storage::fake('public');
        $admin = $this->creerAdmin();
        $excursion = Excursion::factory()->create(['region' => 'Ziguinchor']);

        $this->actingAs($admin)->post('/admin/destinations', [
            'nom' => 'Ziguinchor',
            'accroche' => 'Fleuve et bolongs',
            'actif' => '1',
            'photo_file' => $this->fausseImage('zig.png'),
        ])->assertRedirect(route('admin.destinations.index'));

        $destination = Destination::where('nom', 'Ziguinchor')->firstOrFail();
        $this->assertStringStartsWith('/storage/destinations/', (string) $destination->photo_url);

        $this->actingAs($admin)->put(route('admin.destinations.update', $destination), [
            'nom' => 'Casamance',
            'accroche' => 'Plages et forêts',
            'actif' => '1',
        ])->assertRedirect(route('admin.destinations.index'));

        $this->assertSame('Casamance', $excursion->fresh()->region);

        // Impossible de supprimer un lieu qui a encore des excursions reliées.
        $this->actingAs($admin)
            ->delete(route('admin.destinations.destroy', $destination))
            ->assertRedirect()
            ->assertSessionHas('error');

        $this->assertDatabaseHas('destinations', ['id' => $destination->id]);
    }

    public function test_idy_peut_confirmer_une_demande_et_modifier_les_parametres(): void
    {
        $admin = $this->creerAdmin();
        $reservation = Reservation::factory()->create(['statut' => StatutReservation::EnAttente]);

        $this->actingAs($admin)
            ->patch(route('admin.reservations.statut', $reservation), ['statut' => 'confirmee'])
            ->assertRedirect();

        $this->assertSame(StatutReservation::Confirmee, $reservation->fresh()->statut);

        $this->actingAs($admin)->put(route('admin.parametres.update'), [
            'agence_nom' => 'Idy Sénégal',
            'agence_email' => 'iddrissaguide@gmail.com',
            'agence_whatsapp' => '+221 77 934 10 41',
            'agence_telephone' => '+221 77 111 22 33',
            'horaires' => '7j/7 de 8h à 20h',
            'paiements' => 'Wave, Orange Money',
        ])->assertRedirect();

        $agence = Parametre::agence();
        $this->assertSame('iddrissaguide@gmail.com', $agence['email']);
        $this->assertSame('+221 77 934 10 41', $agence['whatsapp']);
        $this->assertSame('+221 77 111 22 33', $agence['telephone']);
        $this->assertSame(['Wave', 'Orange Money'], $agence['paiements']);

        $this->get('/contact')
            ->assertOk()
            ->assertSee('iddrissaguide@gmail.com')
            ->assertSee('+221 77 934 10 41')
            ->assertSee('+221 77 111 22 33');

        $this->actingAs($admin)->put(route('admin.parametres.compte'), [
            'name' => 'Idrissa',
            'email' => 'iddrissaguide@gmail.com',
            'current_password_account' => 'idy@marc2026',
        ])->assertRedirect()->assertSessionHas('status');

        $this->assertSame('iddrissaguide@gmail.com', $admin->fresh()->email);
        $this->assertSame('Idrissa', $admin->fresh()->name);
    }

    public function test_une_demande_envoyee_par_un_client_apparait_avec_tous_les_details_dans_l_admin(): void
    {
        $admin = $this->creerAdmin();
        $excursion = Excursion::factory()->create(['nom' => 'Delta du Saloum', 'slug' => 'delta-du-saloum']);

        $date = now()->addDays(4)->toDateString();
        $this->post('/reservations', [
            'excursion_id' => $excursion->id,
            'nom' => 'Mamadou Ndiaye',
            'whatsapp' => '+221 77 555 44 33',
            'email' => 'mamadou@exemple.sn',
            'date_excursion' => $date,
            'voyageurs' => 4,
            'lieu_depart' => 'Saly Portudal, Hôtel Lamantin',
            'message' => 'Nous voyageons avec deux enfants, départ souhaité vers 9 h.',
        ])->assertRedirect();

        $reservation = Reservation::firstOrFail();
        $this->assertTrue($reservation->estNouvelle());

        // Endpoint JSON de suivi en direct
        $this->actingAs($admin)
            ->getJson(route('admin.reservations.non-lues'))
            ->assertOk()
            ->assertJsonPath('non_lues', 1)
            ->assertJsonPath('derniere.nom', 'Mamadou Ndiaye')
            ->assertJsonPath('derniere.email', 'mamadou@exemple.sn')
            ->assertJsonPath('derniere.whatsapp', '+221775554433');

        // Ouverture de la fiche complète dans l'admin : affiche tout et marque comme lue
        $this->actingAs($admin)
            ->get(route('admin.reservations.show', $reservation))
            ->assertOk()
            ->assertSee('Mamadou Ndiaye')
            ->assertSee('+221775554433')
            ->assertSee('mamadou@exemple.sn')
            ->assertSee('Saly Portudal, Hôtel Lamantin')
            ->assertSee('Nous voyageons avec deux enfants')
            ->assertSee('Delta du Saloum');

        $this->assertFalse($reservation->fresh()->estNouvelle());

        // Enregistrement d'une note interne
        $this->actingAs($admin)
            ->patch(route('admin.reservations.note', $reservation), [
                'note_admin' => 'Tarif confirmé par WhatsApp, chauffeur prêt.',
            ])->assertRedirect();

        $this->assertSame('Tarif confirmé par WhatsApp, chauffeur prêt.', $reservation->fresh()->note_admin);
    }

    public function test_idy_peut_masquer_un_avis_et_recalculer_la_note(): void
    {
        $admin = $this->creerAdmin();
        $excursion = Excursion::factory()->create(['note' => 0, 'avis_count' => 0]);

        $avis1 = Avis::factory()->create(['excursion_id' => $excursion->id, 'note' => 5, 'publie' => true]);
        $avis2 = Avis::factory()->create(['excursion_id' => $excursion->id, 'note' => 1, 'publie' => true]);

        $this->assertSame(3.0, (float) $excursion->fresh()->note);
        $this->assertSame(2, $excursion->fresh()->avis_count);

        $this->actingAs($admin)->patch(route('admin.avis.toggle', $avis2))->assertRedirect();

        $this->assertFalse($avis2->fresh()->publie);
        $this->assertSame(5.0, (float) $excursion->fresh()->note);
        $this->assertSame(1, $excursion->fresh()->avis_count);
    }

    public function test_confirmer_une_demande_avec_email_envoie_la_confirmation_au_client_et_prepare_whatsapp(): void
    {
        Notification::fake();
        $admin = $this->creerAdmin();

        // Active une configuration SMTP réelle via l'espace paramètres d'Idy.
        $this->actingAs($admin)->put(route('admin.parametres.mail'), [
            'mail_smtp_actif' => '1',
            'mail_host' => 'smtp.gmail.com',
            'mail_port' => 587,
            'mail_username' => 'iddrissaguide@gmail.com',
            'mail_password' => 'abcd efgh ijkl mnop',
            'mail_from_address' => 'iddrissaguide@gmail.com',
            'mail_from_name' => 'Idy — Guide au Sénégal',
        ])->assertRedirect()->assertSessionHas('status');

        $this->assertNotSame('abcd efgh ijkl mnop', Parametre::valeur('mail_password_encrypted'));
        $this->assertSame('abcdefghijklmnop', app(MailConfigService::class)->motDePasseDechiffre());
        $this->assertSame('smtp', config('mail.default'));
        $this->assertSame('smtp.gmail.com', config('mail.mailers.smtp.host'));

        $excursion = Excursion::factory()->create(['nom' => 'Île de Gorée']);
        $reservation = Reservation::factory()->create([
            'excursion_id' => $excursion->id,
            'nom' => 'Aïssatou Diop',
            'whatsapp' => '+221 77 123 45 67',
            'email' => 'aissatou@exemple.sn',
            'statut' => StatutReservation::EnAttente,
        ]);

        $response = $this->actingAs($admin)->patch(route('admin.reservations.statut', $reservation), [
            'statut' => 'confirmee',
            'canal' => 'email_whatsapp',
            'message_confirmation' => 'Rendez-vous à 8h30 devant l’embarcadère de Dakar.',
        ]);

        $response->assertRedirect()->assertSessionHas('status')->assertSessionHas('confirmation_action');

        $fresh = $reservation->fresh();
        $this->assertSame(StatutReservation::Confirmee, $fresh->statut);
        $this->assertSame('email_whatsapp', $fresh->canal_confirmation);
        $this->assertSame('Rendez-vous à 8h30 devant l’embarcadère de Dakar.', $fresh->message_confirmation);
        $this->assertNotNull($fresh->confirmee_le);

        Notification::assertSentOnDemand(
            ReservationConfirmee::class,
            function (ReservationConfirmee $notification, array $channels, AnonymousNotifiable $notifiable): bool {
                $mail = $notification->toMail($notifiable);

                return $notifiable->routes['mail'] === 'aissatou@exemple.sn'
                    && str_contains($mail->subject, 'Excursion confirmée : Île de Gorée')
                    && str_contains(implode(' ', $mail->introLines), '8h30');
            }
        );

        $action = session('confirmation_action');
        $this->assertTrue($action['email_envoye']);
        $this->assertFalse($action['email_non_configure']);
        $this->assertStringStartsWith('https://wa.me/221771234567?text=', $action['whatsapp_url']);
        $this->assertStringContainsString(rawurlencode('8h30'), $action['whatsapp_url']);

        $this->actingAs($admin)
            ->get(route('admin.reservations.show', $reservation))
            ->assertOk()
            ->assertSee('Confirmation prête pour le voyageur')
            ->assertSee('Email + WhatsApp')
            ->assertSee('8h30');
    }

    public function test_sans_smtp_configure_la_confirmation_ne_pretend_pas_avoir_envoye_l_email_et_propose_mailto_et_whatsapp(): void
    {
        Notification::fake();
        config()->set('mail.default', 'log');

        $admin = $this->creerAdmin();
        $reservation = Reservation::factory()->create([
            'nom' => 'Fatou Sall',
            'email' => 'fatou@exemple.sn',
            'whatsapp' => '+221 77 999 88 77',
            'statut' => StatutReservation::EnAttente,
        ]);

        // La fiche propose par défaut la confirmation via WhatsApp avec message prédéfini.
        $this->actingAs($admin)
            ->get(route('admin.reservations.show', $reservation))
            ->assertOk()
            ->assertSee('Confirmer la sortie via WhatsApp')
            ->assertSee('Aperçu du message WhatsApp prédéfini');

        $this->actingAs($admin)->patch(route('admin.reservations.statut', $reservation), [
            'statut' => 'confirmee',
            'canal' => 'email',
            'message_confirmation' => 'Départ à 9h00.',
        ])->assertRedirect()->assertSessionHas('confirmation_action');

        Notification::assertNothingSent();

        $action = session('confirmation_action');
        $this->assertFalse($action['email_envoye']);
        $this->assertTrue($action['email_non_configure']);
        $this->assertStringStartsWith('mailto:fatou@exemple.sn?subject=', $action['mailto_url']);
        $this->assertStringStartsWith('https://wa.me/221779998877?text=', $action['whatsapp_url']);

        // Tester l'envoi sans SMTP renvoie une erreur claire.
        $this->actingAs($admin)
            ->post(route('admin.parametres.mail.test'), ['test_email' => 'iddrissaguide@gmail.com'])
            ->assertRedirect()
            ->assertSessionHas('error');
    }

    public function test_confirmer_sans_email_ou_via_whatsapp_uniquement_n_envoie_pas_d_email(): void
    {
        Notification::fake();
        $admin = $this->creerAdmin();

        $sansEmail = Reservation::factory()->create([
            'email' => null,
            'whatsapp' => '+221 78 000 11 22',
            'statut' => StatutReservation::EnAttente,
        ]);

        $this->actingAs($admin)->patch(route('admin.reservations.statut', $sansEmail), [
            'statut' => 'confirmee',
            'canal' => 'auto',
        ])->assertRedirect()->assertSessionHas('confirmation_action');

        $this->assertSame('whatsapp', $sansEmail->fresh()->canal_confirmation);
        $this->assertFalse(session('confirmation_action')['email_envoye']);
        $this->assertStringStartsWith('https://wa.me/221780001122?text=', session('confirmation_action')['whatsapp_url']);

        $avecEmail = Reservation::factory()->create([
            'email' => 'client@exemple.fr',
            'whatsapp' => '+33 6 11 22 33 44',
            'statut' => StatutReservation::EnAttente,
        ]);

        $this->actingAs($admin)->patch(route('admin.reservations.statut', $avecEmail), [
            'statut' => 'confirmee',
            'canal' => 'whatsapp',
        ])->assertRedirect();

        $this->assertSame('whatsapp', $avecEmail->fresh()->canal_confirmation);
        Notification::assertNothingSent();
    }

    public function test_annuler_une_demande_peut_prevenir_le_voyageur_par_email_selon_le_choix_du_guide(): void
    {
        Notification::fake();
        $admin = $this->creerAdmin();

        config()->set('mail.default', 'smtp');
        config()->set('mail.mailers.smtp.host', 'smtp.gmail.com');
        config()->set('mail.mailers.smtp.username', 'iddrissaguide@gmail.com');

        $resAvecNotif = Reservation::factory()->create([
            'email' => 'paul@exemple.fr',
            'statut' => StatutReservation::EnAttente,
        ]);

        $this->actingAs($admin)->patch(route('admin.reservations.statut', $resAvecNotif), [
            'statut' => 'annulee',
            'notifier_email' => '1',
            'message_confirmation' => 'Je suis disponible le lendemain matin.',
        ])->assertRedirect();

        $this->assertSame(StatutReservation::Annulee, $resAvecNotif->fresh()->statut);
        Notification::assertSentOnDemand(
            ReservationAnnulee::class,
            fn (ReservationAnnulee $notification, array $channels, AnonymousNotifiable $notifiable): bool => $notifiable->routes['mail'] === 'paul@exemple.fr'
        );

        $resSansNotif = Reservation::factory()->create([
            'email' => 'marie@exemple.fr',
            'statut' => StatutReservation::EnAttente,
        ]);

        $this->actingAs($admin)->patch(route('admin.reservations.statut', $resSansNotif), [
            'statut' => 'annulee',
            'notifier_email' => '0',
        ])->assertRedirect();

        $this->assertSame(StatutReservation::Annulee, $resSansNotif->fresh()->statut);
        Notification::assertSentOnDemandTimes(ReservationAnnulee::class, 1);
    }

    public function test_synchronisation_complete_admin_et_public_pour_toutes_les_entites(): void
    {
        Storage::fake('public');
        $admin = $this->creerAdmin();

        // 1. Lieu (Destination) créé en admin -> excursion reliée -> visible sur le public.
        $this->actingAs($admin)->post('/admin/destinations', [
            'nom' => 'Casamance',
            'accroche' => 'Bolongs, rizières et plages dorées',
            'ordre' => 1,
            'actif' => '1',
            'photo_file' => $this->fausseImage('casamance.png'),
        ])->assertRedirect(route('admin.destinations.index'));

        $destination = Destination::where('nom', 'Casamance')->firstOrFail();

        $this->actingAs($admin)->post('/admin/excursions', [
            'nom' => 'Île de Karabane',
            'region' => 'Casamance',
            'categorie' => CategorieExcursion::Nature->value,
            'duree' => DureeExcursion::Journee->value,
            'resume' => 'Navigation en pirogue jusqu’à l’île historique de Karabane.',
            'description' => 'Journée complète en Casamance entre mangrove et patrimoine.',
            'groupe_max' => 10,
            'inclus_texte' => "Pirogue\nDéjeuner\nGuide",
            'actif' => '1',
            'photo_file' => $this->fausseImage('karabane.png'),
        ])->assertRedirect();

        $excursion = Excursion::where('slug', 'ile-de-karabane')->firstOrFail();

        // Vérifie l'affichage immédiat sur l'accueil, le catalogue, la fiche et la réservation.
        $this->get('/')->assertOk()->assertSee('Île de Karabane')->assertSee('Casamance')->assertSee('Bolongs, rizières et plages dorées');
        $this->get('/excursions')->assertOk()->assertSee('Île de Karabane');
        $this->get('/excursions/ile-de-karabane')->assertOk()->assertSee('Île de Karabane')->assertSee('Pirogue');
        $this->get('/reserver')->assertOk()->assertSee('Île de Karabane');

        // Modification de l'excursion + renommage du lieu -> répercutés sur le public.
        $this->actingAs($admin)->put(route('admin.destinations.update', $destination), [
            'nom' => 'Basse Casamance',
            'accroche' => 'Nature tropicale et villages diola',
            'ordre' => 1,
            'actif' => '1',
        ])->assertRedirect();

        $this->actingAs($admin)->put(route('admin.excursions.update', $excursion), [
            'nom' => 'Karabane & Elinkine',
            'slug' => 'ile-de-karabane',
            'region' => 'Basse Casamance',
            'categorie' => CategorieExcursion::Nature->value,
            'duree' => DureeExcursion::Journee->value,
            'resume' => 'Découverte d’Elinkine et de Karabane.',
            'description' => 'Version mise à jour du circuit.',
            'groupe_max' => 8,
            'actif' => '1',
        ])->assertRedirect();

        $this->get('/excursions/ile-de-karabane')
            ->assertOk()
            ->assertSee('Karabane & Elinkine')
            ->assertSee('Basse Casamance');

        // Masquer le lieu le retire bien du carrousel des destinations publiques.
        $this->actingAs($admin)->put(route('admin.destinations.update', $destination), [
            'nom' => 'Basse Casamance',
            'accroche' => 'Nature tropicale et villages diola',
            'ordre' => 1,
            'actif' => '0',
        ])->assertRedirect();

        $this->get('/')->assertOk()->assertDontSee('Nature tropicale et villages diola');

        // 2. Galerie photo : ajout -> visible public -> modification -> masquage -> suppression.
        $this->actingAs($admin)->post('/admin/galerie', [
            'titre' => 'Coucher de soleil à Karabane',
            'lieu' => 'Casamance',
            'categorie' => 'Nature',
            'legende' => 'Fin de journée sur le fleuve',
            'actif' => '1',
            'photo_files' => [$this->fausseImage('sunset.png')],
        ])->assertRedirect(route('admin.galerie.index'));

        $photo = GaleriePhoto::firstOrFail();
        $this->get('/')->assertOk()->assertSee('Coucher de soleil à Karabane');
        $this->get('/galerie')->assertOk()->assertSee('Coucher de soleil à Karabane');

        $this->actingAs($admin)->put(route('admin.galerie.update', $photo), [
            'titre' => 'Lumière dorée à Karabane',
            'lieu' => 'Basse Casamance',
            'categorie' => 'Nature',
            'legende' => 'Photo modifiée',
            'actif' => '1',
            'photo_url' => $photo->photo_url,
        ])->assertRedirect(route('admin.galerie.index'));

        $this->get('/galerie')->assertOk()->assertSee('Lumière dorée à Karabane')->assertDontSee('Coucher de soleil à Karabane');

        $this->actingAs($admin)->patch(route('admin.galerie.toggle', $photo))->assertRedirect();
        $this->get('/galerie')->assertOk()->assertDontSee('Lumière dorée à Karabane');

        $this->actingAs($admin)->delete(route('admin.galerie.destroy', $photo))->assertRedirect();
        $this->assertDatabaseMissing('galerie_photos', ['id' => $photo->id]);

        // 3. Avis public -> visible -> masqué en admin -> disparaît du public & note recalculée à 0.
        $this->post('/avis', [
            'excursion_id' => $excursion->id,
            'nom' => 'Claire Martin',
            'ville' => 'Lyon',
            'note' => 5,
            'commentaire' => 'Superbe journée avec Idy, organisation parfaite !',
        ])->assertRedirect();

        $avis = Avis::firstOrFail();
        $this->get('/avis')->assertOk()->assertSee('Claire Martin')->assertSee('Superbe journée avec Idy');
        $this->assertSame(5.0, (float) $excursion->fresh()->note);

        $this->actingAs($admin)->patch(route('admin.avis.toggle', $avis))->assertRedirect();
        $this->get('/avis')->assertOk()->assertDontSee('Claire Martin')->assertDontSee('Superbe journée avec Idy');
        $this->assertSame(0.0, (float) $excursion->fresh()->note);

        // 4. Masquage puis suppression de l'excursion -> 404 puis disparition, et lieu désormais supprimable.
        $this->actingAs($admin)->patch(route('admin.excursions.toggle', $excursion))->assertRedirect();
        $this->get('/excursions/ile-de-karabane')->assertNotFound();
        $this->get('/excursions')->assertOk()->assertDontSee('Karabane & Elinkine');

        $this->actingAs($admin)->delete(route('admin.excursions.destroy', $excursion))->assertRedirect(route('admin.excursions.index'));
        $this->assertDatabaseMissing('excursions', ['id' => $excursion->id]);

        $this->actingAs($admin)->delete(route('admin.destinations.destroy', $destination))->assertRedirect(route('admin.destinations.index'));
        $this->assertDatabaseMissing('destinations', ['id' => $destination->id]);
    }

    public function test_l_espace_admin_dispose_de_son_propre_manifeste_pwa_installable(): void
    {
        $admin = $this->creerAdmin();

        $this->get('/admin/login')
            ->assertOk()
            ->assertSee('/admin-manifest.webmanifest', false)
            ->assertSee('/icons/admin-apple-touch-icon.png', false)
            ->assertSee('data-pwa-install', false);

        $this->actingAs($admin)
            ->get('/admin')
            ->assertOk()
            ->assertSee('/admin-manifest.webmanifest', false)
            ->assertSee('id="pwaInstallBanner"', false)
            ->assertSee('Installer l’app Admin');

        $manifest = json_decode((string) file_get_contents(public_path('admin-manifest.webmanifest')), true);
        $this->assertIsArray($manifest);
        $this->assertSame('/admin', $manifest['id']);
        $this->assertSame('/admin?source=pwa', $manifest['start_url']);
        $this->assertSame('standalone', $manifest['display']);
        $this->assertFileExists(public_path('icons/admin-icon-192.png'));
        $this->assertFileExists(public_path('icons/admin-icon-512.png'));
        $this->assertFileExists(public_path('icons/admin-icon-maskable-512.png'));
        $this->assertFileExists(public_path('icons/admin-apple-touch-icon.png'));
    }
}
