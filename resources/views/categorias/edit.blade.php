@extends('layouts.app')
@section('titulo', 'Editar categoría')

@section('contenido')
    <h1>Editar categoría</h1>

    <form method="POST" action="{{ route('categorias.update', $categoria) }}">
        @csrf
        @method('PUT')
        @include('categorias._form')

        <div class="acciones">
            <button type="submit">Actualizar categoría</button>
            <a href="{{ route('categorias.index') }}" role="button" class="secondary">Cancelar</a>
        </div>
    </form>
@endsection