@extends('layouts.app')
@section('titulo', 'Nueva venta')

@section('contenido')
    <h1>Registrar venta</h1>

    <form method="POST" action="{{ route('ventas.store') }}">
        @csrf

        <div class="grid">
            <label>
                Cliente
                <select name="cliente_id" required>
                    <option value="">Selecciona un cliente</option>
                    @foreach ($clientes as $cliente)
                        <option value="{{ $cliente->id }}" @selected(old('cliente_id') == $cliente->id)>
                            {{ $cliente->nombres }} {{ $cliente->apellidos }} - {{ $cliente->dni }}
                        </option>
                    @endforeach
                </select>
            </label>

            <label>
                Vendedor
                <select name="vendedor_id" required>
                    <option value="">Selecciona un vendedor</option>
                    @foreach ($vendedores as $vendedor)
                        <option value="{{ $vendedor->id }}" @selected(old('vendedor_id') == $vendedor->id)>
                            {{ $vendedor->nombres }} {{ $vendedor->apellidos }}
                        </option>
                    @endforeach
                </select>
            </label>
        </div>

        <div class="grid">
            <label>
                Producto
                <select name="producto_id" required>
                    <option value="">Selecciona un producto</option>
                    @foreach ($productos as $producto)
                        <option value="{{ $producto->id }}" @selected(old('producto_id') == $producto->id)>
                            {{ $producto->nombre }} - S/ {{ number_format($producto->precio, 2) }} (Stock: {{ $producto->stock }})
                        </option>
                    @endforeach
                </select>
            </label>

            <label>
                Cantidad
                <input type="number" name="cantidad" min="1" value="{{ old('cantidad', 1) }}" required>
            </label>
        </div>

        <label>
            Estado
            <select name="estado" required>
                @foreach (['pendiente' => 'Pendiente', 'pagada' => 'Pagada', 'entregada' => 'Entregada', 'anulada' => 'Anulada'] as $valor => $texto)
                    <option value="{{ $valor }}" @selected(old('estado', 'pagada') === $valor)>{{ $texto }}</option>
                @endforeach
            </select>
        </label>

        <div class="acciones">
            <button type="submit">Registrar venta</button>
            <a href="{{ route('ventas.index') }}" role="button" class="secondary">Cancelar</a>
        </div>
    </form>
@endsection
