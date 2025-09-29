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
        Schema::create('actuadores', function (Blueprint $table) {
            $table->id();
            $table->string('nombre');
            $table->enum('tipo', ['bomba', 'ventilador', 'luz', 'valvula', 'otro']);
            $table->boolean('estado')->default(false); // true = encendido, false = apagado
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('actuadores');
    }
};
