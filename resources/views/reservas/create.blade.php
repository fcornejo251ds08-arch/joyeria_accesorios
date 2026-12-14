@extends('layouts.app')
@section('titulo', 'Programar reserva')

@section('contenido')
    <h1>Programar reserva de asesoría</h1>
    <p>Las asesorías duran 30 minutos y se realizan de 08:00 a 12:00.</p>

    <form method="POST" action="{{ route('reservas.store') }}">
        @csrf
        @include('reservas._form')
        <div class="acciones">
            <button type="submit">Programar reserva</button>
            <a href="{{ route('reservas.index') }}" role="button" class="secondary">Cancelar</a>
        </div>
    </form>
@endsection
