@extends('layouts.app')
@section('titulo', 'Detalle de reserva')

@section('contenido')
    <h1>Reserva de asesoría</h1>

    <article>
        <p><strong>Cliente:</strong> {{ $reserva->cliente->apellidos }}, {{ $reserva->cliente->nombres }} (DNI {{ $reserva->cliente->dni }})</p>
        <p><strong>Vendedor:</strong> {{ $reserva->vendedor->apellidos }}, {{ $reserva->vendedor->nombres }}</p>
        <p><strong>Fecha:</strong> {{ $reserva->fecha_hora->format('d/m/Y') }}</p>
        <p><strong>Horario:</strong> {{ $reserva->fecha_hora->format('H:i') }}–{{ $reserva->fecha_hora_fin->format('H:i') }}</p>
        <p><strong>Motivo:</strong> {{ $reserva->motivo }}</p>
        <p><strong>Estado:</strong> <x-estado-reserva :estado="$reserva->estado" /></p>
    </article>

    <div class="acciones">
        @if (auth()->user()->tieneRol('administrador', 'vendedor') && $reserva->esEditable())
            <a href="{{ route('reservas.edit', $reserva) }}" role="button">Editar reserva</a>
        @endif

        @if (auth()->user()->tieneRol('administrador', 'vendedor'))
            @foreach ($reserva->transicionesPermitidas() as $estado)
                <form method="POST" action="{{ route('reservas.estado', $reserva) }}" style="margin:0;">
                    @csrf
                    @method('PATCH')
                    <input type="hidden" name="estado" value="{{ $estado }}">
                    <button type="submit" class="secondary">{{ \App\Models\Reserva::ACCIONES[$estado] ?? ucfirst($estado) }}</button>
                </form>
            @endforeach
        @endif

        <a href="{{ route('reservas.index') }}" role="button" class="outline">Volver a reservas</a>
    </div>
@endsection
