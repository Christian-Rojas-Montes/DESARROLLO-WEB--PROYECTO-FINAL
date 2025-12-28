<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('resources', function (Blueprint $table) {
            $table->enum('sport_type', ['futbol','voley','tenis'])->nullable()->after('type');
            $table->enum('status', ['disponible','mantenimiento'])->default('disponible')->after('price_per_hour');
        });
    }

    public function down(): void
    {
        Schema::table('resources', function (Blueprint $table) {
            $table->dropColumn(['sport_type','status']);
        });
    }
};