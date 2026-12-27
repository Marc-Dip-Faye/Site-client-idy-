<?php

namespace Tests\Feature;

use App\Enums\StatutReservation;
use App\Models\Excursion;
use App\Models\Reservation;
use App\Notifications\NouvelleReservation;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Notifications\AnonymousNotifiable;
use Illuminate\Support\Facades\Notification;
use Tests\TestCase;

class ReservationTest extends TestCase
{
    use RefreshDatabase;

    private function payloadValide(Excursion $excursion, array $overrides = []): array
    {
        return array_merge([
            'excursion_id' => $excursion->id,
            'nom' => 'Awa Diop',
            'whatsapp' => '+221 77 123 45 67',
            'email' => 'awa@exemple.sn',
            'date_excursion' => now()->addDays(5)->toDateString(),
            'voyageurs' => 2,
            'lieu_depart' => 'Hôtel Terrou-Bi, Dakar',
            'message' => 'Départ souhaité vers 8 h 30.',
        ], $overrides);
    }

    public function test_la_page_de_reservation_affiche_le_catalogue_et_preselectionne_l_excursion(): void
    {
        $excursion = Excursion::factory()->create([
            'nom' => 'Île de Gorée',
            'slug' => 'ile-de-goree',
        ]);

        $response = $this->get('/reserver?excursion=ile-de-goree');

        $response->assertOk();
        $response->assertViewHas('selection', fn (?Excursion $selection) => $selection?->is($excursion));
        $response->assertSee('Île de Gorée');
    }

    public function test_une_demande_valide_cree_la_reservation_et_notifie_l_agence(): void
    {
        Notification::fake();
        config()->set('teranga.agence.email', 'idy@exemple.sn');
        config()->set('teranga.agence.whatsapp', '+221 77 000 00 00');

        $excursion = Excursion::factory()->create([
            'nom' => 'Île de Gorée',
            'slug' => 'ile-de-goree',
            'photo_url' => 'https://images.unsplash.com/photo-1758061290777-33c64d1e8369',
            'photo_alt' => 'Ruelle de Gorée',
        ]);

        $response = $this->post('/reservations', $this->payloadValide($excursion));

        $response->assertRedirect(route('reservations.create', ['excursion' => 'ile-de-goree']));
        $response->assertSessionHas('reservation', function (array $flash): bool {
            return str_starts_with($flash['reference'], 'TE-')
                && $flash['excursion_nom'] === 'Île de Gorée'
                && $flash['voyageurs'] === 2
                && str_starts_with($flash['whatsapp_url'], 'https://wa.me/221770000000?text=');
        });

        $reservation = Reservation::first();
        $this->assertNotNull($reservation);
        $this->assertSame($excursion->id, $reservation->excursion_id);
        $this->assertSame('+221771234567', $reservation->whatsapp);
        $this->assertSame(StatutReservation::EnAttente, $reservation->statut);
        $this->assertSame('https://images.unsplash.com/photo-1758061290777-33c64d1e8369', $reservation->photo_url);
        $this->assertSame('Ruelle de Gorée', $reservation->photo_alt);

        Notification::assertSentTo(
            new AnonymousNotifiable,
            NouvelleReservation::class,
            function (NouvelleReservation $notification, array $channels, AnonymousNotifiable $notifiable) use ($reservation): bool {
                $mail = $notification->toMail($notifiable);

                return $notifiable->routeNotificationFor('mail') === 'idy@exemple.sn'
                    && str_contains($mail->subject, $reservation->reference);
            },
        );
    }

    public function test_la_notification_email_ne_provoque_pas_de_lazy_loading_apres_deserialisation(): void
    {
        $excursion = Excursion::factory()->create(['nom' => 'Delta du Saloum']);
        $reservation = Reservation::factory()->create(['excursion_id' => $excursion->id]);

        // Simule une réservation rechargée sans sa relation (comme après désérialisation en file).
        $frais = Reservation::findOrFail($reservation->id);
        $notification = new NouvelleReservation($frais);
        $mail = $notification->toMail(new AnonymousNotifiable);

        $this->assertStringContainsString($reservation->reference, $mail->subject);
        $this->assertContains('Excursion : Delta du Saloum', $mail->introLines);
    }

    public function test_aucun_email_n_est_envoye_si_l_email_agence_n_est_pas_configure(): void
    {
        Notification::fake();
        config()->set('teranga.agence.email', null);

        $excursion = Excursion::factory()->create();

        $this->post('/reservations', $this->payloadValide($excursion))->assertRedirect();

        Notification::assertNothingSent();
    }

    public function test_une_requete_json_renvoie_201_avec_la_ressource_et_le_lien_whatsapp(): void
    {
        Notification::fake();
        config()->set('teranga.agence.whatsapp', '+221770000000');

        $excursion = Excursion::factory()->create(['slug' => 'lac-rose', 'nom' => 'Lac Rose']);

        $response = $this->postJson('/reservations', $this->payloadValide($excursion));

        $response->assertCreated();
        $response->assertJsonPath('data.excursion.slug', 'lac-rose');
        $response->assertJsonPath('data.statut.valeur', StatutReservation::EnAttente->value);
        $response->assertJsonPath('data.voyageurs', 2);
        $this->assertStringStartsWith('https://wa.me/221770000000?text=', (string) $response->json('whatsapp_url'));
    }

    public function test_une_excursion_inactive_est_refusee(): void
    {
        $excursion = Excursion::factory()->inactive()->create();

        $response = $this->postJson('/reservations', $this->payloadValide($excursion));

        $response->assertUnprocessable();
        $response->assertJsonValidationErrors(['excursion_id']);
        $this->assertDatabaseCount('reservations', 0);
    }

    public function test_les_validations_rejettent_les_donnees_invalides_et_les_tableaux_malformes(): void
    {
        $excursion = Excursion::factory()->create();

        $response = $this->postJson('/reservations', [
            'excursion_id' => $excursion->id,
            'nom' => ['injection'],
            'whatsapp' => ['123'],
            'email' => str_repeat('a', 250).'@exemple.sn',
            'date_excursion' => now()->subDay()->toDateString(),
            'voyageurs' => 99,
        ]);

        $response->assertUnprocessable();
        $response->assertJsonValidationErrors(['nom', 'whatsapp', 'email', 'date_excursion', 'voyageurs']);
    }

    public function test_le_rate_limiter_bloque_les_envois_excessifs(): void
    {
        Notification::fake();
        config()->set('teranga.reservation.limite_par_minute', 2);

        $excursion = Excursion::factory()->create();
        $payload = $this->payloadValide($excursion);

        $this->postJson('/reservations', $payload)->assertCreated();
        $this->postJson('/reservations', $payload)->assertCreated();
        $this->postJson('/reservations', $payload)->assertTooManyRequests();
    }

    public function test_le_marche_de_ngueniene_ne_peut_etre_reserve_que_le_mercredi(): void
    {
        Notification::fake();

        $ngueniene = Excursion::factory()->create([
            'slug' => 'marche-de-ngueniene',
            'nom' => 'Marché de Ngueniène',
            'region' => 'Thiès',
            'actif' => true,
        ]);

        $mercredi = now()->addDays(2)->startOfDay();
        while (! $mercredi->isWednesday()) {
            $mercredi->addDay();
        }
        $jeudi = $mercredi->copy()->addDay();

        // Un jeudi doit être refusé.
        $this->postJson('/reservations', $this->payloadValide($ngueniene, [
            'date_excursion' => $jeudi->toDateString(),
        ]))
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['date_excursion']);

        $this->assertDatabaseCount('reservations', 0);

        // Un mercredi doit être accepté.
        $this->postJson('/reservations', $this->payloadValide($ngueniene, [
            'date_excursion' => $mercredi->toDateString(),
        ]))
            ->assertCreated()
            ->assertJsonPath('data.excursion.slug', 'marche-de-ngueniene');

        $this->assertDatabaseCount('reservations', 1);
    }
}
