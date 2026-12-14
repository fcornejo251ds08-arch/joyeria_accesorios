@extends('layouts.app')

@section('titulo', 'Cliente')

@section('contenido')
    <hgroup>
        <h1>{{ $cliente->apellidos }}, {{ $cliente->nombres }}</h1>
        <p>DNI {{ $cliente->dni }} ·
           {{ $cliente->fecha_nacimiento->age }} años</p>
    </hgroup>

    <article>
        <p><strong>Fecha de nacimiento:</strong>
           {{ $cliente->fecha_nacimiento->format('d/m/Y') }}</p>
        <p><strong>Sexo:</strong>
           {{ $cliente->sexo === 'F' ? 'Femenino' : 'Masculino' }}</p>
        <p><strong>Celular:</strong> {{ $cliente->telefono ?? '—' }}</p>
        <p><strong>Dirección:</strong> {{ $cliente->direccion ?? '—' }}</p>
    </article>

    <h2>Últimas compras</h2>
    @forelse ($ventas as $venta)
        <p>{{ $venta->fecha_venta->format('d/m/Y H:i') }} ·
           {{ $venta->producto->nombre }} ({{ $venta->cantidad }}) ·
           S/ {{ number_format($venta->total, 2) }} · {{ $venta->estado }}</p>
    @empty
        <p>Este cliente no tiene compras registradas.</p>
    @endforelse

    <div class="acciones">
        @if (auth()->user()->tieneRol('administrador', 'vendedor'))
            <a href="{{ route('reservas.create', ['cliente_id' => $cliente->id]) }}" role="button">Programar reserva</a>
        @endif
        <a href="{{ route('clientes.edit', $cliente) }}" role="button">Editar</a>
        <form method="POST" action="{{ route('clientes.destroy', $cliente) }}"
              onsubmit="return confirm('¿Eliminar a este cliente?')">
            @csrf
            @method('DELETE')
            <button type="submit" class="secondary">Eliminar</button>
        </form>
        <a href="{{ route('clientes.index') }}">Volver al listado</a>
    </div>
@endsection