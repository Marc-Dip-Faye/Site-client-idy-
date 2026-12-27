<?php

namespace Tests;

use Illuminate\Foundation\Testing\TestCase as BaseTestCase;

abstract class TestCase extends BaseTestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        // Symfony injecte par défaut "en-us,en;q=0.5" dans les requêtes de test ;
        // on simule un navigateur francophone par défaut et on surcharge dans les tests multilingues.
        $this->withHeader('Accept-Language', 'fr-FR,fr;q=0.9');
    }
}
