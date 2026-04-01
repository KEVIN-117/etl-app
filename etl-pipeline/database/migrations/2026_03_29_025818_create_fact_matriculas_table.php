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
        Schema::create('fact_matriculas', function (Blueprint $table) {
            $table->id();
            // tiempo_id
            $table->foreignId('time_id')->constrained('dim_tiempos');
            // estudiante_id
            $table->foreignId('student_id')->constrained('dim_estudiantes');
            // programa_id
            $table->foreignId('program_id')->constrained('dim_programas');
            // facultad_id
            $table->foreignId('faculty_id')->constrained('dim_facultads');
            // tipo_id
            $table->foreignId('type_id')->constrained('dim_tipos');
            // valor
            $table->decimal('amount', 10, 2)->default(1);
            // periodo
            $table->integer('period')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('fact_matriculas');
    }
};
