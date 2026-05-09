<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('centros', function (Blueprint $table) {
            $table->id();
            $table->string('clave')->nullable();
            $table->string('telebachillerato');
            $table->string('clave_centro_trabajo')->nullable();
            $table->string('municipio')->nullable();
            $table->string('encargado')->nullable();
            $table->string('correo_encargado')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('centros');
    }
};