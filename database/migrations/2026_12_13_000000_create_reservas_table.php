<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('reservas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('cliente_id')->constrained()->restrictOnDelete();
            $table->foreignId('vendedor_id')->constrained('vendedores')->restrictOnDelete();
            $table->dateTime('fecha_hora');
            $table->dateTime('fecha_hora_fin');
            $table->string('motivo', 200);
            $table->string('estado')->default('pendiente');
            $table->timestamps();

            $table->index(['vendedor_id', 'fecha_hora']);
            $table->index(['cliente_id', 'fecha_hora']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('reservas');
    }
};
