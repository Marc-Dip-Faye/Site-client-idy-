<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('reservations', function (Blueprint $table) {
            $table->timestamp('vu_le')->nullable()->after('photo_alt');
            $table->text('note_admin')->nullable()->after('vu_le');
            $table->index('vu_le');
        });
    }

    public function down(): void
    {
        Schema::table('reservations', function (Blueprint $table) {
            $table->dropIndex(['vu_le']);
            $table->dropColumn(['vu_le', 'note_admin']);
        });
    }
};
