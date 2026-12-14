@extends('layouts.app')
@section('titulo', 'Detalle de categoría')

@section('contenido')
    <h1>{{ $categoria->nombre }}</h1>
    <p>{{ $categoria->descripcion ?: 'Sin descripción.' }}</p>

    <h2>Productos</h2>
    <ul>
        @forelse ($categoria->productos as $producto)
            <li>
                <a href="{{ route('productos.show', $producto) }}">{{ $producto->nombre }}</a>
                - S/ {{ number_format($producto->precio, 2) }}
            </li>
        @empty
            <li>No hay productos en esta categoría.</li>
        @endforelse
    </ul>

    <a href="{{ route('categorias.index') }}" role="button" class="secondary">Volver</a>
@endsection
