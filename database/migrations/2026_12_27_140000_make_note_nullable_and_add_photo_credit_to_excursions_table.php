<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public $withinTransaction = false;

    public function up(): void
    {
        Schema::table('excursions', function (Blueprint $table) {
            $table->decimal('note', 3, 1)->nullable()->default(null)->change();

            if (! Schema::hasColumn('excursions', 'photo_credit')) {
                $table->json('photo_credit')->nullable()->after('photo_alt');
            }
        });
    }

    public function down(): void
    {
        Schema::table('excursions', function (Blueprint $table) {
            if (Schema::hasColumn('excursions', 'photo_credit')) {
                $table->dropColumn('photo_credit');
            }

            $table->decimal('note', 3, 1)->default(0)->nullable(false)->change();
        });
    }
};
