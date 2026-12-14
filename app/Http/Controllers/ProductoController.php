<?php

namespace App\Http\Controllers;

use App\Models\Categoria;
use App\Models\Producto;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ProductoController extends Controller
{
    public function index(Request $request)
    {
        $buscar   = trim($request->input('buscar', ''));
        $material = $request->input('material');
        $estado   = $request->input('estado', 'activos');

        $productos = Producto::with('categoria')
            ->deMaterial($material)
            ->when($estado === 'activos', fn ($q) => $q->activos())
            ->when($estado === 'inactivos', fn ($q) => $q->where('estado', 'inactivo'))
            ->when($buscar, function ($q, $buscar) {
                $q->where(function ($q) use ($buscar) {
                    $q->where('nombre', 'ilike', "%$buscar%")
                      ->orWhere('codigo', 'ilike', "$buscar%");
                });
            })
            ->withCount('ventas')
            ->orderBy('nombre')
            ->paginate(10)
            ->withQueryString();

        return view('productos.index',
            compact('productos', 'buscar', 'material', 'estado'));
    }

    public function create()
    {
        $categorias = Categoria::orderBy('nombre')->get();

        return view('productos.create', compact('categorias'));
    }

    public function store(Request $request)
    {
        $datos = $this->validar($request);

        $producto = Producto::create($datos);

        return redirect()
            ->route('productos.show', $producto)
            ->with('ok', 'Producto registrado correctamente.');
    }

    public function show(Producto $producto)
    {
        $producto->load('categoria');

        return view('productos.show', compact('producto'));
    }

    public function edit(Producto $producto)
    {
        $categorias = Categoria::orderBy('nombre')->get();

        return view('productos.edit', compact('producto', 'categorias'));
    }

    public function update(Request $request, Producto $producto)
    {
        $datos = $this->validar($request, $producto);

        $producto->update($datos);

        return redirect()
            ->route('productos.show', $producto)
            ->with('ok', 'Producto actualizado correctamente.');
    }

    private function validar(Request $request, ?Producto $producto = null): array
    {
        return $request->validate([
            'categoria_id' => ['required', 'exists:categorias,id'],
            'codigo'       => ['required', 'string', 'max:50', Rule::unique('productos', 'codigo')->ignore($producto?->id)],
            'nombre'       => ['required', 'string', 'max:150'],
            'material'     => ['required', Rule::in(Producto::MATERIALES)],
            'precio'       => ['required', 'numeric', 'min:0'],
            'stock'        => ['required', 'integer', 'min:0'],
            'estado'       => ['required', Rule::in(['activo', 'inactivo'])],
        ]);
    }
}