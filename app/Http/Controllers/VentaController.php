<?php

namespace App\Http\Controllers;

use App\Models\Cliente;
use App\Models\Producto;
use App\Models\Venta;
use App\Models\Vendedor;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class VentaController extends Controller
{
    public function index()
    {
        $ventas = Venta::with(['cliente', 'vendedor', 'producto'])
            ->latest('fecha_venta')
            ->paginate(10);

        return view('ventas.index', compact('ventas'));
    }

    public function create()
    {
        $clientes = Cliente::orderBy('nombres')->get();
        $vendedores = Vendedor::where('activo', true)->orderBy('nombres')->get();
        $productos = Producto::where('estado', 'activo')->where('stock', '>', 0)->orderBy('nombre')->get();

        return view('ventas.create', compact('clientes', 'vendedores', 'productos'));
    }

    public function store(Request $request)
    {
        $datos = $request->validate([
            'cliente_id' => ['required', 'exists:clientes,id'],
            'vendedor_id' => ['required', 'exists:vendedores,id'],
            'producto_id' => ['required', 'exists:productos,id'],
            'cantidad' => ['required', 'integer', 'min:1'],
            'estado' => ['required', Rule::in(['pendiente', 'pagada', 'entregada', 'anulada'])],
        ]);

        if (auth()->user()->tieneRol('vendedor')) {
            $vendedor = auth()->user()->vendedor;
            if (! $vendedor || ! $vendedor->activo) {
                throw \Illuminate\Validation\ValidationException::withMessages([
                    'vendedor_id' => 'Tu usuario no tiene un vendedor activo asociado.',
                ]);
            }
            $datos['vendedor_id'] = $vendedor->id;
        }

        $venta = DB::transaction(function () use ($datos) {
            $producto = Producto::whereKey($datos['producto_id'])
                ->where('estado', 'activo')
                ->lockForUpdate()
                ->firstOrFail();

            if ($datos['estado'] !== 'anulada' && $producto->stock < $datos['cantidad']) {
                throw \Illuminate\Validation\ValidationException::withMessages([
                    'cantidad' => "Stock insuficiente. Disponible: {$producto->stock}.",
                ]);
            }

            $venta = Venta::create([
                ...$datos,
                'numero_boleta' => 'B-' . now()->format('ymd') . '-' . str_pad((string) (Venta::count() + 1), 4, '0', STR_PAD_LEFT),
                'fecha_venta' => now(),
                'total' => round($producto->precio * $datos['cantidad'], 2),
            ]);

            if ($datos['estado'] !== 'anulada') {
                $producto->decrement('stock', $datos['cantidad']);
            }

            return $venta;
        });

        return redirect()
            ->route('ventas.show', $venta)
            ->with('ok', 'Venta registrada correctamente.');
    }

    public function show(Venta $venta)
    {
        $venta->load(['cliente', 'vendedor', 'producto']);

        return view('ventas.show', compact('venta'));
    }

    public function destroy(Venta $venta)
    {
        DB::transaction(function () use ($venta) {
            if ($venta->estado !== 'anulada') {
                $producto = Producto::lockForUpdate()->findOrFail($venta->producto_id);
                $producto->increment('stock', $venta->cantidad);
            }
            $venta->delete();
        });

        return redirect()
            ->route('ventas.index')
            ->with('ok', 'Venta eliminada correctamente.');
    }
}