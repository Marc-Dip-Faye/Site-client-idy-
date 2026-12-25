<?php

namespace Tests\Feature;

use App\Models\Excursion;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AvisPublicTest extends TestCase
{
    use RefreshDatabase;

    public function test_le_public_peut_deposer_un_avis_et_mettre_a_jour_la_note_de_l_excursion(): void
    {
        $excursion = Excursion::factory()->create([
            'nom' => 'Île de Gorée',
            'slug' => 'ile-de-goree',
            'note' => 0,
            'avis_count' => 0,
        ]);

        $this->post('/avis', [
            'excursion_id' => $excursion->id,
            'nom' => 'Fatou Sall',
            'ville' => 'Dakar',
            'note' => 5,
            'commentaire' => 'Une journée magnifique à Gorée avec Idy, très attentif.',
        ])->assertRedirect()->assertSessionHas('avis_ok');

        $this->post('/avis', [
            'excursion_id' => $excursion->id,
            'nom' => 'Lucas Martin',
            'ville' => 'Bordeaux',
            'note' => 4,
            'commentaire' => 'Très belle visite guidée, rythme parfait et belles découvertes.',
        ])->assertRedirect();

        $excursion->refresh();
        $this->assertSame(4.5, (float) $excursion->note);
        $this->assertSame(2, $excursion->avis_count);

        $this->get('/excursions/ile-de-goree')
            ->assertOk()
            ->assertSee('Fatou Sall')
            ->assertSee('Lucas Martin');
    }

    public function test_un_avis_invalide_est_rejete(): void
    {
        $this->post('/avis', [
            'nom' => '',
            'note' => 7,
            'commentaire' => 'Court',
        ])->assertSessionHasErrors(['nom', 'note', 'commentaire']);
    }
}
