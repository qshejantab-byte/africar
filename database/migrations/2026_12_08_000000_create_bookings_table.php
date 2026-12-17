<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('vehicles', function (Blueprint $table) {
            $table->unsignedSmallInteger('units')->nullable()->after('seats'); // how many AFRICAR has. Empty = not confirmed yet
        });

        Schema::create('bookings', function (Blueprint $table) {
            $table->id();
            $table->string('reference')->unique();   // what people say on the phone
            $table->string('token')->unique();       // the secret part of the customer's link
            $table->uuid('form_key')->unique();      // the same form sent twice makes one booking
            $table->foreignId('vehicle_id')->constrained();
            $table->string('status')->default('requested')->index(); // requested, confirmed, declined or cancelled

            $table->dateTime('pickup_at');
            $table->dateTime('return_at');
            $table->unsignedTinyInteger('people');
            $table->boolean('with_driver');

            // The price as it was shown to the customer. Later price changes do not touch it.
            $table->json('price_lines');
            $table->decimal('estimate_usd', 10, 2)->nullable(); // empty = AFRICAR makes the price

            $table->string('name');
            $table->string('email');
            $table->string('phone');
            $table->text('note')->nullable();

            // AFRICAR's answer
            $table->decimal('total_usd', 10, 2)->nullable();
            $table->decimal('deposit_usd', 10, 2)->nullable();
            $table->text('answer')->nullable();
            $table->foreignId('answered_by')->nullable()->constrained('users')->nullOnDelete();
            $table->dateTime('answered_at')->nullable();
            $table->timestamps();

            $table->index(['vehicle_id', 'pickup_at', 'return_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('bookings');
        Schema::table('vehicles', fn (Blueprint $table) => $table->dropColumn('units'));
    }
};
