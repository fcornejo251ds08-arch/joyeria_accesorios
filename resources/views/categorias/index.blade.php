@extends('layouts.app')
@section('titulo', 'Categorías')

@section('contenido')
    <div style="display:flex; justify-content:space-between; align-items:center;">
        <h1>Categorías</h1>
        @if (auth()->user()?->rol === 'administrador')
            <a href="{{ route('categorias.create') }}" role="button">+ Nueva categoría</a>
        @endif
    </div>

    <table>
        <thead>
            <tr>
                <th>Nombre</th>
                <th>Descripción</th>
                <th>Productos</th>
                @if (auth()->user()?->rol === 'administrador')
                    <th>Acciones</th>
                @endif
            </tr>
        </thead>
        <tbody>
            @forelse ($categorias as $categoria)
                <tr>
                    <td><strong>{{ $categoria->nombre }}</strong></td>
                    <td>{{ $categoria->descripcion ?? '—' }}</td>
                    <td>{{ $categoria->productos_count }}</td>
                    @if (auth()->user()?->rol === 'administrador')
                        <td>
                            <div class="acciones">
                                <a href="{{ route('categorias.edit', $categoria) }}">Editar</a>
                                <form method="POST" action="{{ route('categorias.destroy', $categoria) }}" style="margin:0;" onsubmit="return confirm('¿Eliminar la categoría {{ $categoria->nombre }}?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="outline contrast" style="padding: 0.2rem 0.6rem; font-size: 0.85rem;">
                                        Eliminar
                                    </button>
                                </form>
                            </div>
                        </td>
                    @endif
                </tr>
            @empty
                <tr>
                    <td colspan="{{ auth()->user()?->rol === 'administrador' ? 4 : 3 }}">No hay categorías registradas.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    {{ $categorias->links() }}
@endsection