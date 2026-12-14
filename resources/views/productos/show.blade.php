@extends('layouts.app')
@section('titulo', $producto->nombre)

@section('contenido')
    <div style="display:flex; justify-content:space-between; align-items:center;">
        <h1>{{ $producto->nombre }}</h1>
        <x-estado :estado="$producto->estado" />
    </div>

    <article>
        <p><strong>Código SKU:</strong> <code>{{ $producto->codigo }}</code></p>
        <p><strong>Categoría:</strong> {{ $producto->categoria?->nombre ?? '—' }}</p>
        <p><strong>Material:</strong> {{ $producto->material }}</p>
        <p><strong>Precio:</strong> S/ {{ number_format($producto->precio, 2) }}</p>
        <p><strong>Stock disponible:</strong> {{ $producto->stock }} unidades</p>
    </article>

    <div class="acciones">
        <a href="{{ route('productos.edit', $producto) }}" role="button">Editar producto</a>

        <form method="POST" action="{{ route('productos.estado', $producto) }}" style="margin:0;">
            @csrf
            @method('PATCH')
            <button type="submit" class="outline">
                {{ $producto->estado === 'activo' ? 'Desactivar' : 'Activar' }}
            </button>
        </form>

        <a href="{{ route('productos.index') }}" role="button" class="secondary">Volver al listado</a>
    </div>
@endsection