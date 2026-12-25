<?php

namespace Tests\Unit;

use App\Models\Excursion;
use PHPUnit\Framework\TestCase;

class ExcursionTest extends TestCase
{
    public function test_normaliser_supprime_les_accents_la_casse_et_les_espaces_superflus(): void
    {
        $this->assertSame('ile de goree dakar', Excursion::normaliser("  Île   de Gorée\tDakar  "));
        $this->assertSame('', Excursion::normaliser(null));
    }

    public function test_url_photo_rejette_les_protocoles_dangereux_et_les_urls_invalides(): void
    {
        $this->assertNull(Excursion::urlPhoto('javascript:alert(1)'));
        $this->assertNull(Excursion::urlPhoto('https://'));
        $this->assertNull(Excursion::urlPhoto('  '));
        $this->assertSame('https://example.com/photo.jpg', Excursion::urlPhoto(' https://example.com/photo.jpg '));
    }

    public function test_optimiser_url_photo_adapte_la_largeur_pour_unsplash_et_pexels(): void
    {
        $unsplash = Excursion::optimiserUrlPhoto('https://images.unsplash.com/photo-123?w=1800', 480);
        $pexels = Excursion::optimiserUrlPhoto('https://images.pexels.com/photos/1/p.jpeg?w=1800', 160);
        $autre = Excursion::optimiserUrlPhoto('https://cdn.exemple.sn/image.jpg', 480);

        $this->assertStringContainsString('w=480', (string) $unsplash);
        $this->assertStringContainsString('auto=format', (string) $unsplash);
        $this->assertStringContainsString('w=160', (string) $pexels);
        $this->assertStringContainsString('cs=tinysrgb', (string) $pexels);
        $this->assertSame('https://cdn.exemple.sn/image.jpg', $autre);
    }

    public function test_galerie_photos_filtre_les_entrees_invalides(): void
    {
        $excursion = new Excursion([
            'nom' => 'Gorée',
            'galerie' => [
                'https://example.com/1.jpg',
                ['url' => 'https://example.com/2.jpg', 'legende' => 'Débarcadère'],
                ['url' => 'javascript:alert(1)', 'legende' => 'Invalide'],
                ['url' => '', 'legende' => 'Vide'],
            ],
        ]);

        $galerie = $excursion->galeriePhotos();

        $this->assertCount(2, $galerie);
        $this->assertSame('Gorée', $galerie[0]['alt']);
        $this->assertSame('Débarcadère', $galerie[1]['legende']);
    }
}
