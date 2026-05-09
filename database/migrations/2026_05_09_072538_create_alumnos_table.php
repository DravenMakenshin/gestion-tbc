<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('alumnos', function (Blueprint $table) {
            $table->id();

            $table->string('matricula')->unique();
            $table->foreignId('centro_id')->constrained('centros')->cascadeOnDelete();

            $table->string('estatus')->nullable();
            $table->string('nombre')->nullable();
            $table->string('paterno')->nullable();
            $table->string('materno')->nullable();
            $table->string('genero')->nullable();
            $table->string('generacion')->nullable();
            $table->string('municipio_residencia')->nullable();
            $table->string('pais_nacimiento')->nullable();

            $table->date('fecha_nacimiento')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('alumnos');
    }
};