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
        Schema::create('fact_admisiones', function (Blueprint $table) {
            $table->id();
            // tiempo_id
            $table->foreignId('time_id')->constrained('dim_tiempos');
            // estudiante_id
            $table->foreignId('student_id')->constrained('dim_estudiantes');
            // programa_id
            $table->foreignId('program_id')->constrained('dim_programas');
            // tipo_id
            $table->foreignId('type_id')->constrained('dim_tipos');
            // puntaje NUMERIC(5,2),
            $table->decimal('score', 5, 2);
            $table->string('status');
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
        Schema::dropIfExists('fact_admisiones');
    }
};
