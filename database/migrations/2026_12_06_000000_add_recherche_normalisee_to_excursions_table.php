<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('excursions', function (Blueprint $table) {
            $table->text('recherche_normalisee')->nullable();
        });

        DB::table('excursions')->chunkById(200, function ($excursions) {
            foreach ($excursions as $excursion) {
                $texte = Str::ascii(mb_strtolower(implode(' ', array_filter([
                    $excursion->nom,
                    $excursion->resume,
                    $excursion->description,
                    $excursion->localisation,
                    $excursion->region,
                ]))));

                DB::table('excursions')->where('id', $excursion->id)->update([
                    'recherche_normalisee' => trim((string) preg_replace('/\s+/', ' ', $texte)),
                ]);
            }
        });
    }

    public function down(): void
    {
        Schema::table('excursions', function (Blueprint $table) {
            $table->dropColumn('recherche_normalisee');
        });
    }
};
