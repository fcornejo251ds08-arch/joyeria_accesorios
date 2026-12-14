@extends('layouts.app')

@section('titulo', 'Usuarios')

@section('contenido')
    <div style="display:flex; justify-content:space-between; align-items:center;">
        <h1>Usuarios del sistema</h1>
        <a href="{{ route('usuarios.create') }}" role="button">+ Nuevo usuario</a>
    </div>

    <table>
        <thead>
            <tr>
                <th>Nombre</th>
                <th>Correo</th>
                <th>Rol</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
        @foreach ($usuarios as $u)
            <tr>
                <td>{{ $u->name }}</td>
                <td>{{ $u->email }}</td>
                <td>{{ $u->nombreRol() }}</td>
                <td class="acciones">
                    <a href="{{ route('usuarios.edit', $u) }}">Editar</a>
                    @unless ($u->is(auth()->user()))
                        <form method="POST"
                              action="{{ route('usuarios.destroy', $u) }}"
                              style="margin:0;"
                              onsubmit="return confirm('¿Eliminar a este usuario?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="secondary">Eliminar</button>
                        </form>
                    @endunless
                </td>
            </tr>
        @endforeach
        </tbody>
    </table>

    {{ $usuarios->links() }}
@endsection