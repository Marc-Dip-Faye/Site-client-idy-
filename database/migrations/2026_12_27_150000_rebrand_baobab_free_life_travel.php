<?php

use App\Models\Parametre;
use App\Support\CatalogueCache;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public $withinTransaction = false;

    public function up(): void
    {
        if (Schema::hasTable('parametres')) {
            $nomActuel = DB::table('parametres')->where('cle', 'agence_nom')->value('valeur');

            if ($nomActuel === null || in_array(trim((string) $nomActuel), ['', 'Idy — Guide au Sénégal', 'Idy Sénégal', 'Teranga Excursions'], true)) {
                DB::table('parametres')->updateOrInsert(
                    ['cle' => 'agence_nom'],
                    ['valeur' => 'Baobab Free Life Travel', 'updated_at' => now(), 'created_at' => now()],
                );
            }

            $bioActuelle = DB::table('parametres')->where('cle', 'guide_bio')->value('valeur');

            if ($bioActuelle !== null && str_contains((string) $bioActuelle, 'Je m’appelle Idy')) {
                DB::table('parametres')
                    ->where('cle', 'guide_bio')
                    ->update([
                        'valeur' => 'Je m’appelle Idrisse, guide officiel de Baobab Free Life Travel. Je vous accueille et vous accompagne pour découvrir le Sénégal loin des visites pressées, avec ses histoires, ses paysages et ses rencontres.',
                        'updated_at' => now(),
                    ]);
            }

            $photoActuelle = DB::table('parametres')->where('cle', 'guide_photo')->value('valeur');

            if ($photoActuelle === null || str_contains((string) $photoActuelle, 'unsplash.com')) {
                DB::table('parametres')->updateOrInsert(
                    ['cle' => 'guide_photo'],
                    ['valeur' => '/photo/guide-idrissa.jpg', 'updated_at' => now(), 'created_at' => now()],
                );
            }
        }

        if (Schema::hasTable('users')) {
            DB::table('users')
                ->where('name', 'Idy')
                ->update(['name' => 'Idrisse', 'updated_at' => now()]);
        }

        if (Schema::hasTable('galerie_photos')) {
            DB::table('galerie_photos')
                ->where('titre', 'Idy, votre guide sur le terrain')
                ->update(['titre' => 'Idrisse, votre guide officiel sur le terrain', 'updated_at' => now()]);

            DB::table('galerie_photos')
                ->where('legende', 'Idy avec un groupe de voyageuses sur la plage face aux pirogues.')
                ->update(['legende' => 'Idrisse avec un groupe de voyageuses sur la plage face aux pirogues.', 'updated_at' => now()]);
        }

        Cache::forget(Parametre::CACHE_KEY);
        CatalogueCache::oublier();
    }

    public function down(): void
    {
        // Migration de marque idempotente : pas de retour destructif.
    }
};
