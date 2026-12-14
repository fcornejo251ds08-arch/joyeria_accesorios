@extends('layouts.app')
@section('titulo', 'Editar producto')

@section('contenido')
    <h1>Editar producto</h1>

    <form method="POST" action="{{ route('productos.update', $producto) }}">
        @csrf
        @method('PUT')

        @include('productos._form')

        <div class="acciones">
            <button type="submit">Actualizar producto</button>
            <a href="{{ route('productos.show', $producto) }}" role="button" class="secondary">Cancelar</a>
        </div>
    </form>
@endsection