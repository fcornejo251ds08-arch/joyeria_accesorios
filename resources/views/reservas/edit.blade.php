@extends('layouts.app')
@section('titulo', 'Editar reserva')

@section('contenido')
    <h1>Editar reserva</h1>
    <form method="POST" action="{{ route('reservas.update', $reserva) }}">
        @csrf
        @method('PUT')
        @include('reservas._form')
        <div class="acciones">
            <button type="submit">Guardar cambios</button>
            <a href="{{ route('reservas.show', $reserva) }}" role="button" class="secondary">Cancelar</a>
        </div>
    </form>
@endsection
