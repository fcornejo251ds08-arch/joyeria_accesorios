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
        Schema::create('productos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('categoria_id')->constrained()->restrictOnDelete();
            $table->string('codigo', 15)->unique();
            $table->string('nombre', 100);
            $table->string('material', 60);
            $table->decimal('precio', 10, 2);
            $table->integer('stock')->default(0);
            $table->enum('estado', ['disponible', 'agotado', 'descontinuado'])
                  ->default('disponible');
            $table->timestamps();

            $table->index(['categoria_id', 'estado']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('productos');
    }
};
