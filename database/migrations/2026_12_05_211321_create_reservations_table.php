<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('reservations', function (Blueprint $table) {
            $table->id();
            $table->string('reference')->unique();
            $table->foreignId('excursion_id')->constrained()->restrictOnDelete();
            $table->string('nom');
            $table->string('whatsapp', 25);
            $table->string('email')->nullable();
            $table->date('date_excursion');
            $table->unsignedSmallInteger('voyageurs');
            $table->string('lieu_depart', 200)->nullable();
            $table->string('statut')->default('en_attente');
            $table->text('message')->nullable();
            $table->timestamps();
            $table->index('statut');
            $table->index(['excursion_id', 'date_excursion']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('reservations');
    }
};
