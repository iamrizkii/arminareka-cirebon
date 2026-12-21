<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('packages', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('slug')->unique();
            $table->string('category')->default('Umroh Reguler');
            $table->string('badge')->nullable();
            $table->string('poster_path');
            $table->string('duration')->nullable();
            $table->string('hotel_makkah')->nullable();
            $table->string('hotel_madinah')->nullable();
            $table->string('airline')->nullable();
            $table->string('departure_city')->nullable();
            $table->unsignedBigInteger('starting_price')->nullable();
            $table->string('price_label')->nullable();
            $table->string('price_quad')->nullable();
            $table->string('price_triple')->nullable();
            $table->string('price_double')->nullable();
            $table->string('dp_info')->nullable();
            $table->text('facilities')->nullable();
            $table->text('whatsapp_message')->nullable();
            $table->boolean('is_featured')->default(false);
            $table->boolean('is_active')->default(true);
            $table->integer('sort_order')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('packages');
    }
};
