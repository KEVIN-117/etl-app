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
        Schema::create('dim_estudiantes', function (Blueprint $table) {
            $table->id();
            $table->bigInteger('id_estudiante_oltp');
            $table->string('ci');
            $table->string('estado'); // ->enum(['activo', 'egresado', 'retirado'])
            $table->foreignId('time_id')->constrained('dim_tiempos');
            $table->date('birth_date');
            // relation by sex
            // $table->foreignId('sex_id')->constrained('dim_sexos');
            $table->char('gender', 1);
            // relation by program
            $table->foreignId('program_id')->constrained('dim_programas');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('dim_estudiantes');
    }
};
