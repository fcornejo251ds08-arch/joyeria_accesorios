@extends('layouts.app')
@section('titulo', 'Productos')

@section('contenido')
    <div style="display:flex; justify-content:space-between; align-items:center;">
        <h1>Productos</h1>
        @if (auth()->user()?->rol === 'administrador')
            <a href="{{ route('productos.create') }}" role="button">+ Nuevo producto</a>
        @endif
    </div>

    <form method="GET">
        <div class="grid">
            <select name="material">
                <option value="">Todos los materiales</option>
                @foreach (\App\Models\Producto::MATERIALES as $mat)
                    <option value="{{ $mat }}" @selected($material === $mat)>
                        {{ $mat }}
                    </option>
                @endforeach
            </select>

            <select name="estado">
                <option value="activos"   @selected($estado === 'activos')>Solo activos</option>
                <option value="inactivos" @selected($estado === 'inactivos')>Solo inactivos</option>
                <option value="todos"     @selected($estado === 'todos')>Todos</option>
            </select>

            <input type="search" name="buscar" value="{{ $buscar }}"
                   placeholder="Nombre o código SKU">

            <button type="submit" class="outline">Filtrar</button>
        </div>
    </form>

    <table>
        <thead>
            <tr>
                <th>Código SKU</th>
                <th>Nombre</th>
                <th>Categoría</th>
                <th>Material</th>
                <th>Precio</th>
                <th>Stock</th>
                <th>Estado</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($productos as $producto)
                <tr>
                    <td><code>{{ $producto->codigo }}</code></td>
                    <td>{{ $producto->nombre }}</td>
                    <td>{{ $producto->categoria?->nombre ?? '—' }}</td>
                    <td>{{ $producto->material }}</td>
                    <td>S/ {{ number_format($producto->precio, 2) }}</td>
                    <td>{{ $producto->stock }}</td>
                    <td><x-estado :estado="$producto->estado" /></td>
                    <td>
                        <div class="acciones">
                            <a href="{{ route('productos.show', $producto) }}">Ver</a>
                            @if (auth()->user()?->rol === 'administrador')
                                <a href="{{ route('productos.edit', $producto) }}">Editar</a>
                                <form method="POST" action="{{ route('productos.estado', $producto) }}" style="margin:0;">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="outline" style="padding: 0.2rem 0.6rem; font-size: 0.85rem;">
                                        {{ $producto->estado === 'activo' ? 'Desactivar' : 'Activar' }}
                                    </button>
                                </form>
                            @endif
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="8">No hay productos con ese filtro.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    {{ $productos->links() }}
@endsection