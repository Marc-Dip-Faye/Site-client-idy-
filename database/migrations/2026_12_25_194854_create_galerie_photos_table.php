<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public $withinTransaction = false;

    public function up(): void
    {
        if (Schema::hasTable('galerie_photos')) {
            return;
        }

        Schema::create('galerie_photos', function (Blueprint $table) {
            $table->id();
            $table->string('titre', 140);
            $table->string('legende', 255)->nullable();
            $table->string('categorie', 60)->nullable()->index();
            $table->string('lieu', 120)->nullable();
            $table->string('photo_url', 500);
            $table->unsignedSmallInteger('ordre')->default(0);
            $table->boolean('actif')->default(true);
            $table->timestamps();
            $table->index(['actif', 'ordre']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('galerie_photos');
    }
};
