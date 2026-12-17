<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('vehicles', function (Blueprint $table) {
            $table->id();
            $table->string('slug')->unique();
            $table->string('name');
            $table->string('category');
            $table->string('journey');                          // city, family, upcountry, safari or group
            $table->unsignedTinyInteger('seats');
            $table->unsignedTinyInteger('bags');
            $table->string('transmission');
            $table->string('fuel')->nullable();                 // empty = not confirmed yet
            $table->decimal('daily_price_usd', 8, 2)->nullable(); // empty = price on request
            $table->string('summary');
            $table->json('photos');                             // names from config/photos.php
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('vehicles');
    }
};
