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
        Schema::create('programacion_riego', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('cultivo_id');
            $table->date('fecha_programacion');
            $table->time('hora_inicio');
            $table->time('hora_fin');
            $table->integer('duracion')->comment('Duración en minutos');
            $table->boolean('activo')->default(true);
            $table->timestamps();

            // Relación con la tabla cultivos
            $table->foreign('cultivo_id')->references('id')->on('cultivos')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('programacion_riego');
    }
};
