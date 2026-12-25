<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public $withinTransaction = false;

    public function up(): void
    {
        // Migration exécutée une seule fois : nettoie les anciennes données de démo avant la mise en ligne,
        // tout en préservant les avis publiés.
        if (Schema::hasTable('avis')) {
            DB::table('avis')->update(['excursion_id' => null]);
        }

        foreach (['reservations', 'excursions', 'destinations', 'galerie_photos'] as $table) {
            if (Schema::hasTable($table)) {
                DB::table($table)->delete();
            }
        }
    }

    public function down(): void {}
};
