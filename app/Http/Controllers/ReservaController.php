<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreReservaRequest;
use App\Http\Requests\UpdateReservaRequest;
use App\Models\Cliente;
use App\Models\Reserva;
use App\Models\User;
use App\Models\Vendedor;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class ReservaController extends Controller
{
    public function index(Request $request)
    {
        $filtros = $request->validate([
            'fecha' => ['nullable', 'date_format:Y-m-d'],
            'estado' => ['nullable', Rule::in(Reserva::ESTADOS)],
            'vendedor' => ['nullable', 'integer', 'exists:vendedores,id'],
            'buscar' => ['nullable', 'string', 'max:100'],
        ]);

        $operador = DB::connection()->getDriverName() === 'pgsql' ? 'ilike' : 'like';
        $reservas = Reserva::query()
            ->visiblesPara($request->user())
            ->with(['cliente', 'vendedor'])
            ->when($filtros['fecha'] ?? null, fn ($query, $fecha) => $query->whereDate('fecha_hora', $fecha))
            ->when($filtros['estado'] ?? null, fn ($query, $estado) => $query->where('estado', $estado))
            ->when($filtros['vendedor'] ?? null, fn ($query, $vendedor) => $query->where('vendedor_id', $vendedor))
            ->when($filtros['buscar'] ?? null, function ($query, $buscar) use ($operador) {
                $query->whereHas('cliente', function ($clienteQuery) use ($buscar, $operador) {
                    $termino = "%{$buscar}%";
                    $clienteQuery->where('nombres', $operador, $termino)
                        ->orWhere('apellidos', $operador, $termino)
                        ->orWhere('dni', $operador, $termino);
                });
            })
            ->orderBy('fecha_hora')
            ->paginate(15)
            ->withQueryString();

        $vendedores = $request->user()->tieneRol('vendedor')
            ? Vendedor::whereKey($request->user()->vendedor?->id)->get()
            : Vendedor::where('activo', true)->orderBy('nombres')->get();

        return view('reservas.index', compact('reservas', 'vendedores', 'filtros'));
    }

    public function create(Request $request)
    {
        $clientes = Cliente::orderBy('apellidos')->orderBy('nombres')->get();
        $vendedores = $this->vendedoresDisponibles($request->user());
        $clienteId = $request->query('cliente_id');

        return view('reservas.create', compact('clientes', 'vendedores', 'clienteId'));
    }

    public function store(StoreReservaRequest $request)
    {
        $datos = $request->validated();
        $datos['vendedor_id'] = $this->vendedorAsignado($request->user(), $datos['vendedor_id']);
        $inicio = Carbon::createFromFormat(
            '!Y-m-d H:i',
            $datos['fecha'].' '.$datos['hora'],
            config('app.timezone')
        );

        $reserva = Reserva::create([
            'cliente_id' => $datos['cliente_id'],
            'vendedor_id' => $datos['vendedor_id'],
            'fecha_hora' => $inicio,
            'fecha_hora_fin' => $inicio->copy()->addMinutes(Reserva::DURACION_MINUTOS),
            'motivo' => $datos['motivo'],
            'estado' => 'pendiente',
        ]);

        return redirect()->route('reservas.show', $reserva)
            ->with('ok', 'Reserva programada correctamente.');
    }

    public function show(Request $request, Reserva $reserva)
    {
        $this->asegurarVisibilidad($request->user(), $reserva);
        $reserva->load(['cliente', 'vendedor']);

        return view('reservas.show', compact('reserva'));
    }

    public function edit(Request $request, Reserva $reserva)
    {
        $this->asegurarVisibilidad($request->user(), $reserva);
        abort_unless($reserva->esEditable(), 403, 'Esta reserva ya no se puede editar.');

        $clientes = Cliente::orderBy('apellidos')->orderBy('nombres')->get();
        $vendedores = $this->vendedoresDisponibles($request->user());
        $fecha = $reserva->fecha_hora->format('Y-m-d');
        $hora = $reserva->fecha_hora->format('H:i');

        return view('reservas.edit', compact('reserva', 'clientes', 'vendedores', 'fecha', 'hora'));
    }

    public function update(UpdateReservaRequest $request, Reserva $reserva)
    {
        $this->asegurarVisibilidad($request->user(), $reserva);
        abort_unless($reserva->esEditable(), 403, 'Esta reserva ya no se puede editar.');

        $datos = $request->validated();
        $datos['vendedor_id'] = $this->vendedorAsignado($request->user(), $datos['vendedor_id']);
        $inicio = Carbon::createFromFormat(
            '!Y-m-d H:i',
            $datos['fecha'].' '.$datos['hora'],
            config('app.timezone')
        );

        $reserva->update([
            'cliente_id' => $datos['cliente_id'],
            'vendedor_id' => $datos['vendedor_id'],
            'fecha_hora' => $inicio,
            'fecha_hora_fin' => $inicio->copy()->addMinutes(Reserva::DURACION_MINUTOS),
            'motivo' => $datos['motivo'],
        ]);

        return redirect()->route('reservas.show', $reserva)
            ->with('ok', 'Reserva actualizada correctamente.');
    }

    public function cambiarEstado(Request $request, Reserva $reserva)
    {
        abort_unless($request->user()->tieneRol('administrador', 'vendedor'), 403);
        $this->asegurarVisibilidad($request->user(), $reserva);

        $datos = $request->validate([
            'estado' => ['required', Rule::in(Reserva::ESTADOS)],
        ]);

        if (! in_array($datos['estado'], $reserva->transicionesPermitidas(), true)) {
            throw ValidationException::withMessages([
                'estado' => 'No se permite esa transición para el estado actual de la reserva.',
            ]);
        }

        $reserva->update(['estado' => $datos['estado']]);

        return back()->with('ok', 'Estado de la reserva actualizado.');
    }

    private function vendedoresDisponibles(User $usuario)
    {
        if ($usuario->tieneRol('vendedor')) {
            $vendedor = $usuario->vendedor;

            return $vendedor && $vendedor->activo ? collect([$vendedor]) : collect();
        }

        return Vendedor::where('activo', true)->orderBy('nombres')->get();
    }

    private function vendedorAsignado(User $usuario, int|string $vendedorId): int
    {
        if ($usuario->tieneRol('administrador')) {
            return (int) $vendedorId;
        }

        $vendedor = $usuario->vendedor;
        if (! $vendedor || ! $vendedor->activo) {
            throw ValidationException::withMessages([
                'vendedor_id' => 'Tu usuario no tiene una ficha de vendedor activa asociada.',
            ]);
        }

        return $vendedor->id;
    }

    private function asegurarVisibilidad(User $usuario, Reserva $reserva): void
    {
        if ($usuario->tieneRol('vendedor')) {
            abort_unless($usuario->vendedor?->id === $reserva->vendedor_id, 404);
        }
    }
}
