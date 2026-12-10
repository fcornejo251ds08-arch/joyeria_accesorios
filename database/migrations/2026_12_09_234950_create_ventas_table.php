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
        Schema::create('ventas', function (Blueprint $table) {
            $table->id();
            $table->string('numero_boleta', 15)->unique();
            $table->foreignId('cliente_id')->constrained()->restrictOnDelete();
            $table->foreignId('vendedor_id')
                  ->constrained('vendedores')->restrictOnDelete();
            $table->foreignId('producto_id')->constrained()->restrictOnDelete();
            $table->integer('cantidad');
            $table->decimal('total', 10, 2);
            $table->dateTime('fecha_venta');
            $table->enum('estado', ['pendiente', 'pagada', 'entregada', 'anulada'])
                  ->default('pagada');
            $table->timestamps();

            $table->index(['vendedor_id', 'fecha_venta']);
            $table->index(['cliente_id', 'fecha_venta']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('ventas');
    }
};
