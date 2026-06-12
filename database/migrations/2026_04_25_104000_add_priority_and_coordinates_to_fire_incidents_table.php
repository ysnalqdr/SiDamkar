<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('fire_incidents', function (Blueprint $table) {
            $table->boolean('near_lpg')->default(false)->after('source_risk');
            $table->unsignedTinyInteger('priority_level')->default(3)->after('near_lpg');
            $table->decimal('latitude', 10, 7)->nullable()->after('status');
            $table->decimal('longitude', 10, 7)->nullable()->after('latitude');
        });
    }

    public function down(): void
    {
        Schema::table('fire_incidents', function (Blueprint $table) {
            $table->dropColumn(['near_lpg', 'priority_level', 'latitude', 'longitude']);
        });
    }
};
