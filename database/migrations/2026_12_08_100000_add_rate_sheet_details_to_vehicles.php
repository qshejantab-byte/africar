<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('vehicles', function (Blueprint $table) {
            $table->string('years')->nullable()->after('name');                      // model years, such as 2019 to 2023
            $table->string('drive')->nullable()->after('transmission');              // 4WD or 2WD
            $table->unsignedTinyInteger('seats_from')->nullable()->after('journey'); // when not every car has the same number of seats
        });
    }

    public function down(): void
    {
        Schema::table('vehicles', fn (Blueprint $table) => $table->dropColumn(['years', 'drive', 'seats_from']));
    }
};
