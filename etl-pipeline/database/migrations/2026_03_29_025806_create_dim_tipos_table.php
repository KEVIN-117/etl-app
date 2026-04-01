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
        Schema::create('dim_tipos', function (Blueprint $table) {
            /*
                CREATE TABLE dim_tipo (
                    id SERIAL PRIMARY KEY,
                    categoria VARCHAR(50), -- matricula, beca, admision
                    nombre VARCHAR(50)
                );
            */
            $table->id();
            $table->string('category');
            $table->string('name');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('dim_tipos');
    }
};
