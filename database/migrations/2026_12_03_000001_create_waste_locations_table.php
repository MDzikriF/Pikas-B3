<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('waste_locations', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('type')->index();          // 'drop_box_b3' | 'bank_sampah_induk' | 'bank_sampah_unit'
            $table->string('type_label');
            $table->string('region')->index();
            $table->text('address');
            $table->string('accepted_waste');
            $table->boolean('accepts_b3')->default(false)->index();
            $table->string('open_hours');
            $table->string('phone')->nullable();
            $table->decimal('latitude', 10, 7);
            $table->decimal('longitude', 10, 7);
            $table->text('notes')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('waste_locations');
    }
};
