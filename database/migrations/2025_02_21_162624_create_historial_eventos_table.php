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
        Schema::create('historial_eventos', function (Blueprint $table) {
            $table->id();
            $table->string('tipo'); // Ejemplo: 'Sensor', 'Actuador', 'Sistema'
            $table->unsignedBigInteger('usuario_id')->nullable(); // Usuario que generó el evento
            $table->string('descripcion'); // Detalle del evento
            $table->timestamp('fecha_hora')->useCurrent();
            $table->timestamps();

            // Relación con la tabla de usuarios
            $table->foreign('usuario_id')->references('id')->on('usuarios')->onDelete('set null');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('historial_eventos');
    }
};
