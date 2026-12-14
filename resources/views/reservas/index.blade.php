@extends('layouts.app')
@section('titulo', 'Reservas de asesoría')

@section('contenido')
    <div style="display:flex; justify-content:space-between; align-items:center;">
        <h1>Reservas de asesoría</h1>
        @if (auth()->user()->tieneRol('administrador', 'vendedor'))
            <a href="{{ route('reservas.create') }}" role="button">+ Programar reserva</a>
        @endif
    </div>

    <nav class="acciones">
        <a href="{{ route('reservas.index', ['fecha' => today()->toDateString()]) }}">Reservas de hoy</a>
        <a href="{{ route('reservas.index') }}">Quitar filtros</a>
    </nav>

    <form method="GET" action="{{ route('reservas.index') }}">
        <div class="grid">
            <label>Fecha
                <input type="date" name="fecha" value="{{ $filtros['fecha'] ?? '' }}">
            </label>
            <label>Estado
                <select name="estado">
                    <option value="">Todos los estados</option>
                    @foreach (\App\Models\Reserva::ESTADOS as $estado)
                        <option value="{{ $estado }}" @selected(($filtros['estado'] ?? '') === $estado)>{{ ucfirst($estado) }}</option>
                    @endforeach
                </select>
            </label>
            @if (! auth()->user()->tieneRol('vendedor'))
                <label>Vendedor
                    <select name="vendedor">
                        <option value="">Todos los vendedores</option>
                        @foreach ($vendedores as $vendedor)
                            <option value="{{ $vendedor->id }}" @selected((string) ($filtros['vendedor'] ?? '') === (string) $vendedor->id)>
                                {{ $vendedor->apellidos }}, {{ $vendedor->nombres }}
                            </option>
                        @endforeach
                    </select>
                </label>
            @endif
            <label>Buscar cliente
                <input type="search" name="buscar" value="{{ $filtros['buscar'] ?? '' }}" placeholder="Nombre, apellido o DNI">
            </label>
        </div>
        <button type="submit" class="outline">Filtrar</button>
    </form>

    <table>
        <thead>
            <tr>
                <th>Fecha y hora</th>
                <th>Cliente</th>
                <th>Vendedor</th>
                <th>Motivo</th>
                <th>Estado</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($reservas as $reserva)
                <tr>
                    <td>{{ $reserva->fecha_hora->format('d/m/Y H:i') }}–{{ $reserva->fecha_hora_fin->format('H:i') }}</td>
                    <td>{{ $reserva->cliente->apellidos }}, {{ $reserva->cliente->nombres }}</td>
                    <td>{{ $reserva->vendedor->apellidos }}, {{ $reserva->vendedor->nombres }}</td>
                    <td>{{ $reserva->motivo }}</td>
                    <td><x-estado-reserva :estado="$reserva->estado" /></td>
                    <td><a href="{{ route('reservas.show', $reserva) }}">Ver</a></td>
                </tr>
            @empty
                <tr><td colspan="6">No hay reservas que coincidan con los filtros.</td></tr>
            @endforelse
        </tbody>
    </table>

    {{ $reservas->links() }}
@endsection
