@extends('layouts.app')
@section('titulo', 'Nueva categoría')

@section('contenido')
    <h1>Registrar categoría</h1>

    <form method="POST" action="{{ route('categorias.store') }}">
        @csrf
        @include('categorias._form')

        <div class="acciones">
            <button type="submit">Guardar categoría</button>
            <a href="{{ route('categorias.index') }}" role="button" class="secondary">Cancelar</a>
        </div>
    </form>
@endsection