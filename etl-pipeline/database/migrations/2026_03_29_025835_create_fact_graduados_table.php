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
        Schema::create('fact_graduados', function (Blueprint $table) {
            $table->id();
            // tiempo_id 
            $table->foreignId('time_id')->constrained('dim_tiempos');
            // estudiante_id 
            $table->foreignId('student_id')->constrained('dim_estudiantes');
            // programa_id 
            $table->foreignId('program_id')->constrained('dim_programas');
            // modalidad
            $table->string('modality');
            // promedio_final NUMERIC(5,2),
            $table->decimal('final_average', 5, 2);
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
        Schema::dropIfExists('fact_graduados');
    }
};
