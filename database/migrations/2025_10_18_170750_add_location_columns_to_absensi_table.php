<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('absensi')) {
            Schema::table('absensi', function (Blueprint $table) {
                if (!Schema::hasColumn('absensi', 'latitude')) {
                    $table->string('latitude')->nullable()->after('jam_pulang');
                }
                if (!Schema::hasColumn('absensi', 'longitude')) {
                    $table->string('longitude')->nullable()->after('latitude');
                }
                if (!Schema::hasColumn('absensi', 'lokasi')) {
                    $table->text('lokasi')->nullable()->after('longitude');
                }
            });
        }
    }

    public function down(): void
    {
        Schema::table('absensi', function (Blueprint $table) {
            $table->dropColumn(['latitude', 'longitude', 'lokasi']);
        });
    }
};
