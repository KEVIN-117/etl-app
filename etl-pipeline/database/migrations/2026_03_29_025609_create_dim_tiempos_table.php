<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('dim_tiempos', function (Blueprint $table) {
            $table->id();
            $table->date('date')->unique();
            $table->integer('year');
            $table->integer('month');
            $table->integer('day');
            $table->integer('week');
            $table->integer('quarter');
            $table->string('day_of_week');
            $table->string('month_name');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('dim_tiempos');
    }
};
