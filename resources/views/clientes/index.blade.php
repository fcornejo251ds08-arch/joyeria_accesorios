@extends('layouts.app')

@section('titulo', 'Clientes')

@section('contenido')
    <hgroup>
        <h1>Clientes</h1>
        <p>{{ $clientes->total() }} clientes encontrados</p>
    </hgroup>

    <form method="GET" action="{{ route('clientes.index') }}" role="search">
        <input type="search" name="buscar" value="{{ $buscar }}"
               placeholder="Buscar por DNI o apellidos">
        <button type="submit">Buscar</button>
    </form>

    <p>
        <a href="{{ route('clientes.create') }}" role="button">+ Registrar cliente</a>
    </p>

    <table>
        <thead>
            <tr>
                <th>DNI</th><th>Apellidos y nombres</th><th>Edad</th>
                <th>Teléfono</th><th></th>
            </tr>
        </thead>
        <tbody>
            @forelse ($clientes as $cliente)
                <tr>
                    <td>{{ $cliente->dni }}</td>
                    <td>{{ $cliente->apellidos }}, {{ $cliente->nombres }}</td>
                    <td>{{ $cliente->fecha_nacimiento->age }} años</td>
                    <td>{{ $cliente->telefono ?? '—' }}</td>
                    <td>
                        <a href="{{ route('clientes.show', $cliente) }}">Ver</a>
                    </td>
                </tr>
            @empty
                <tr><td colspan="5">No se encontraron clientes.</td></tr>
            @endforelse
        </tbody>
    </table>
   <div class="acciones">
        @if ($clientes->onFirstPage())
            <span>&laquo; Anterior</span>
        @else
            <a href="{{ $clientes->previousPageUrl() }}">&laquo; Anterior</a>
        @endif

        @if ($clientes->hasMorePages())
            <a href="{{ $clientes->nextPageUrl() }}">Siguiente &raquo;</a>
        @else
            <span>Siguiente &raquo;</span>
        @endif
    </div>
@endsection