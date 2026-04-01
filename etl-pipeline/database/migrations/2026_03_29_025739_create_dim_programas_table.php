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
        Schema::create('dim_programas', function (Blueprint $table) {
            $table->id();
            $table->bigInteger('id_programa_oltp')->unique();
            $table->string('name')->unique();
            $table->string('code')->unique();
            $table->string('level');
            // relation by faculty
            $table->foreignId('faculty_id')->constrained('dim_facultads');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('dim_programas');
    }
};
