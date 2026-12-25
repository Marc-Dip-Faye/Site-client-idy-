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
            if (! Schema::hasColumn('reservations', 'vu_le')) {
                $table->timestamp('vu_le')->nullable()->after('photo_alt');
                $table->index('vu_le');
            }

            if (! Schema::hasColumn('reservations', 'note_admin')) {
                $table->text('note_admin')->nullable()->after('vu_le');
            }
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
