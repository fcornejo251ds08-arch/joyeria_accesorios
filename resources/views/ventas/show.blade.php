@extends('layouts.app')
@section('titulo', 'Detalle de venta')

@section('contenido')
    <h1>Venta {{ $venta->numero_boleta }}</h1>

    <table>
        <tbody>
            <tr><th>Fecha</th><td>{{ $venta->fecha_venta->format('d/m/Y H:i') }}</td></tr>
            <tr><th>Cliente</th><td>{{ $venta->cliente->nombres }} {{ $venta->cliente->apellidos }}</td></tr>
            <tr><th>Vendedor</th><td>{{ $venta->vendedor->nombres }} {{ $venta->vendedor->apellidos }}</td></tr>
            <tr><th>Producto</th><td>{{ $venta->producto->nombre }}</td></tr>
            <tr><th>Cantidad</th><td>{{ $venta->cantidad }}</td></tr>
            <tr><th>Precio unitario</th><td>S/ {{ number_format($venta->producto->precio, 2) }}</td></tr>
            <tr><th>Total</th><td>S/ {{ number_format($venta->total, 2) }}</td></tr>
            <tr><th>Estado</th><td>{{ ucfirst($venta->estado) }}</td></tr>
        </tbody>
    </table>

    <a href="{{ route('ventas.index') }}" role="button" class="secondary">Volver</a>
@endsection
