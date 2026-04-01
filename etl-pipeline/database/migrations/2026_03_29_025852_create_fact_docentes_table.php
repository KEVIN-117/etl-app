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
        Schema::create('fact_docentes', function (Blueprint $table) {
            $table->id();
            // tiempo_id 
            $table->foreignId('time_id')->constrained('dim_tiempos');
            // facultad_id 
            $table->foreignId('faculty_id')->constrained('dim_facultads');
            // tipo_id 
            $table->foreignId('type_id')->constrained('dim_tipos');
            // grado
            $table->string('degree');
            // cantidad INT DEFAULT 1
            $table->integer('amount')->default(1);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('fact_docentes');
    }
};
