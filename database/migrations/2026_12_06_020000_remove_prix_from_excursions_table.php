<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasColumn('excursions', 'prix')) {
            Schema::table('excursions', function (Blueprint $table) {
                $table->dropColumn('prix');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('excursions') && ! Schema::hasColumn('excursions', 'prix')) {
            Schema::table('excursions', function (Blueprint $table) {
                $table->unsignedInteger('prix')->nullable();
            });
        }
    }
};
