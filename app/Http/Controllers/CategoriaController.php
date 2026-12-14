<?php

namespace App\Http\Controllers;

use App\Models\Categoria;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class CategoriaController extends Controller
{
    public function index()
    {
        $categorias = Categoria::withCount('productos')
            ->orderBy('nombre')
            ->paginate(10);

        return view('categorias.index', compact('categorias'));
    }

    public function create()
    {
        return view('categorias.create', ['categoria' => new Categoria()]);
    }

    public function store(Request $request)
    {
        $datos = $request->validate([
            'nombre' => ['required', 'string', 'max:60', 'unique:categorias,nombre'],
            'descripcion' => ['nullable', 'string', 'max:150'],
        ]);

        $datos['activo'] = true;
        $categoria = Categoria::create($datos);

        return redirect()->route('categorias.index')
            ->with('ok', 'Categoría registrada correctamente.');
    }

    public function show(Categoria $categoria)
    {
        $categoria->load(['productos' => fn ($query) => $query->orderBy('nombre')]);

        return view('categorias.show', compact('categoria'));
    }

    public function edit(Categoria $categoria)
    {
        return view('categorias.edit', compact('categoria'));
    }

    public function update(Request $request, Categoria $categoria)
    {
        $datos = $request->validate([
            'nombre' => [
                'required',
                'string',
                'max:60',
                Rule::unique('categorias', 'nombre')->ignore($categoria),
            ],
            'descripcion' => ['nullable', 'string', 'max:150'],
        ]);

        $categoria->update($datos);

        return redirect()->route('categorias.index')
            ->with('ok', 'Categoría actualizada correctamente.');
    }

    public function destroy(Categoria $categoria)
    {
        if ($categoria->productos()->exists()) {
            return back()->with('error', 'No se puede eliminar: la categoría tiene productos registrados.');
        }

        $categoria->delete();

        return redirect()->route('categorias.index')
            ->with('ok', 'Categoría eliminada correctamente.');
    }
}
