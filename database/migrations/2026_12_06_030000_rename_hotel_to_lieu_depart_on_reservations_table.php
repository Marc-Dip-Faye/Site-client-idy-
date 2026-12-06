<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('reservations')) {
            return;
        }

        if (Schema::hasColumn('reservations', 'hotel') && ! Schema::hasColumn('reservations', 'lieu_depart')) {
            Schema::table('reservations', function (Blueprint $table) {
                $table->renameColumn('hotel', 'lieu_depart');
            });

            Schema::table('reservations', function (Blueprint $table) {
                $table->string('lieu_depart', 200)->nullable()->change();
            });
        }
    }

    public function down(): void
    {
        if (! Schema::hasTable('reservations') || ! Schema::hasColumn('reservations', 'lieu_depart')) {
            return;
        }

        DB::table('reservations')->whereNull('lieu_depart')->update(['lieu_depart' => '']);

        Schema::table('reservations', function (Blueprint $table) {
            $table->string('lieu_depart', 200)->nullable(false)->change();
            $table->renameColumn('lieu_depart', 'hotel');
        });
    }
};
