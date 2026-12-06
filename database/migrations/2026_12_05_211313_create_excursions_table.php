<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('excursions', function (Blueprint $table) {
            $table->id();
            $table->string('nom');
            $table->string('slug')->unique();
            $table->string('resume', 200);
            $table->text('description');
            $table->string('duree');
            $table->string('categorie')->index();
            $table->string('region')->index();
            $table->string('localisation')->nullable();
            $table->string('horaire_depart')->nullable();
            $table->string('badge')->nullable();
            $table->string('badge_color')->nullable();
            $table->decimal('note', 3, 1)->default(0);
            $table->unsignedInteger('avis_count')->default(0);
            $table->unsignedSmallInteger('groupe_max')->default(12);
            $table->string('niveau')->nullable();
            $table->boolean('favori')->default(false);
            $table->string('scene')->nullable();
            $table->json('inclus')->nullable();
            $table->string('image')->nullable();
            $table->boolean('actif')->default(true);
            $table->unsignedSmallInteger('ordre')->default(0);
            $table->timestamps();
            $table->index(['actif', 'ordre']);
            $table->index('duree');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('excursions');
    }
};
