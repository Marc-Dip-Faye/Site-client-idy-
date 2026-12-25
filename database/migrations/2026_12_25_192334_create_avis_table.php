<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public $withinTransaction = false;

    public function up(): void
    {
        if (Schema::hasTable('avis')) {
            return;
        }

        Schema::create('avis', function (Blueprint $table) {
            $table->id();
            $table->foreignId('excursion_id')->nullable()->constrained()->cascadeOnDelete();
            $table->string('nom', 120);
            $table->string('ville', 120)->nullable();
            $table->unsignedTinyInteger('note');
            $table->text('commentaire');
            $table->boolean('publie')->default(true);
            $table->timestamps();
            $table->index(['publie', 'created_at']);
            $table->index(['excursion_id', 'publie']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('avis');
    }
};
