<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('fire_incidents', function (Blueprint $table) {
            $table->id();
            $table->string('reporter_name');
            $table->string('phone', 30);
            $table->string('location');
            $table->string('severity_level', 20);
            $table->string('source_risk', 50);
            $table->text('description');
            $table->string('status', 30)->default('Dalam Penanganan');
            $table->timestamp('occurred_at');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('fire_incidents');
    }
};
