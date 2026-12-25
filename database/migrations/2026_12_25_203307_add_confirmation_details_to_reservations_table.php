<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public $withinTransaction = false;

    public function up(): void
    {
        Schema::table('reservations', function (Blueprint $table) {
            if (! Schema::hasColumn('reservations', 'confirmee_le')) {
                $table->timestamp('confirmee_le')->nullable()->after('note_admin');
            }

            if (! Schema::hasColumn('reservations', 'canal_confirmation')) {
                $table->string('canal_confirmation', 30)->nullable()->after('confirmee_le');
            }

            if (! Schema::hasColumn('reservations', 'message_confirmation')) {
                $table->text('message_confirmation')->nullable()->after('canal_confirmation');
            }
        });
    }

    public function down(): void
    {
        Schema::table('reservations', function (Blueprint $table) {
            $table->dropColumn(['confirmee_le', 'canal_confirmation', 'message_confirmation']);
        });
    }
};
