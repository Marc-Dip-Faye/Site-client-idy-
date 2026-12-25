<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public $withinTransaction = false;

    public function up(): void
    {
        if (Schema::hasTable('destinations')) {
            return;
        }

        Schema::create('destinations', function (Blueprint $table) {
            $table->id();
            $table->string('nom')->unique();
            $table->string('slug')->unique();
            $table->string('accroche', 200);
            $table->string('photo_url', 500)->nullable();
            $table->string('photo_alt', 255)->nullable();
            $table->string('scene', 60)->default('scene-hero');
            $table->string('couleur', 20)->default('#1F5C60');
            $table->unsignedSmallInteger('ordre')->default(0);
            $table->boolean('actif')->default(true);
            $table->timestamps();
            $table->index(['actif', 'ordre']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('destinations');
    }
};
