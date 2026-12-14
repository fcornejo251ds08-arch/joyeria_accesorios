@extends('layouts.app')
@section('titulo', 'Nuevo producto')

@section('contenido')
    <h1>Nuevo producto</h1>

    <form method="POST" action="{{ route('productos.store') }}">
        @csrf

        @include('productos._form', ['producto' => null])

        <div class="acciones">
            <button type="submit">Guardar producto</button>
            <a href="{{ route('productos.index') }}" role="button" class="secondary">Cancelar</a>
        </div>
    </form>
@endsection