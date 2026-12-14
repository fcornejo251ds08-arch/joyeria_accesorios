@extends('layouts.app')
@section('titulo', 'Ventas')

@section('contenido')
    <div style="display:flex; justify-content:space-between; align-items:center;">
        <h1>Ventas</h1>
        @if (auth()->user()->tieneRol('administrador', 'vendedor'))
            <a href="{{ route('ventas.create') }}" role="button">+ Nueva venta</a>
        @endif
    </div>

    <table>
        <thead>
            <tr>
                <th>Boleta</th>
                <th>Fecha</th>
                <th>Cliente</th>
                <th>Producto</th>
                <th>Cantidad</th>
                <th>Total</th>
                <th>Estado</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($ventas as $venta)
                <tr>
                    <td><code>{{ $venta->numero_boleta }}</code></td>
                    <td>{{ $venta->fecha_venta->format('d/m/Y H:i') }}</td>
                    <td>{{ $venta->cliente->nombres }} {{ $venta->cliente->apellidos }}</td>
                    <td>{{ $venta->producto->nombre }}</td>
                    <td>{{ $venta->cantidad }}</td>
                    <td>S/ {{ number_format($venta->total, 2) }}</td>
                    <td>{{ ucfirst($venta->estado) }}</td>
                    <td>
                        <div class="acciones">
                            <a href="{{ route('ventas.show', $venta) }}">Ver</a>
                            @if (auth()->user()->tieneRol('administrador'))
                                <form method="POST" action="{{ route('ventas.destroy', $venta) }}" style="margin:0;" onsubmit="return confirm('¿Eliminar esta venta?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="outline contrast" style="padding:0.2rem 0.6rem;">Eliminar</button>
                                </form>
                            @endif
                        </div>
                    </td>
                </tr>
            @empty
                <tr><td colspan="8">No hay ventas registradas.</td></tr>
            @endforelse
        </tbody>
    </table>
    {{ $ventas->links() }}
@endsection
