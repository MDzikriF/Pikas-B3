<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('waste_locations', function (Blueprint $table) {
            $table->string('external_id')->nullable()->after('id')->index();
            $table->string('source')->default('dlh_dki')->after('external_id')->index();
            $table->string('kecamatan')->nullable()->after('region')->index();
            $table->string('kelurahan')->nullable()->after('kecamatan')->index();
            $table->string('rw', 20)->nullable()->after('kelurahan');
            $table->string('rt', 20)->nullable()->after('rw');
            $table->text('maps_url')->nullable()->after('longitude');
        });
    }

    public function down(): void
    {
        Schema::table('waste_locations', function (Blueprint $table) {
            $table->dropColumn([
                'external_id',
                'source',
                'kecamatan',
                'kelurahan',
                'rw',
                'rt',
                'maps_url',
            ]);
        });
    }
};
