<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('excursions', function (Blueprint $table) {
            $table->string('photo_url', 500)->nullable()->after('image');
            $table->string('photo_alt', 255)->nullable()->after('photo_url');
            $table->json('galerie')->nullable()->after('photo_alt');
        });

        Schema::table('reservations', function (Blueprint $table) {
            $table->string('photo_url', 500)->nullable()->after('message');
            $table->string('photo_alt', 255)->nullable()->after('photo_url');
        });
    }

    public function down(): void
    {
        Schema::table('reservations', function (Blueprint $table) {
            $table->dropColumn(['photo_url', 'photo_alt']);
        });

        Schema::table('excursions', function (Blueprint $table) {
            $table->dropColumn(['photo_url', 'photo_alt', 'galerie']);
        });
    }
};
