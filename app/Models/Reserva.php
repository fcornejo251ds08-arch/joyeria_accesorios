<?php

namespace App\Models;

use Carbon\Carbon;
use Carbon\CarbonInterface;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Reserva extends Model
{
    use HasFactory;

    public const DURACION_MINUTOS = 30;

    public const INICIO_JORNADA = '08:00';

    public const FIN_JORNADA = '12:00';

    public const ESTADOS = ['pendiente', 'confirmada', 'atendida', 'cancelada'];

    public const ACTIVAS = ['pendiente', 'confirmada'];

    public const TRANSICIONES = [
        'pendiente' => ['confirmada', 'cancelada'],
        'confirmada' => ['cancelada'],
        'atendida' => [],
        'cancelada' => [],
    ];

    public const ACCIONES = [
        'confirmada' => 'Confirmar',
        'cancelada' => 'Cancelar reserva',
    ];

    protected $fillable = [
        'cliente_id',
        'vendedor_id',
        'fecha_hora',
        'fecha_hora_fin',
        'motivo',
        'estado',
    ];

    protected function casts(): array
    {
        return [
            'fecha_hora' => 'datetime',
            'fecha_hora_fin' => 'datetime',
        ];
    }

    public static function turnos(): array
    {
        $inicio = Carbon::createFromTimeString(self::INICIO_JORNADA);
        $fin = Carbon::createFromTimeString(self::FIN_JORNADA);
        $turnos = [];

        while ($inicio->copy()->addMinutes(self::DURACION_MINUTOS)->lessThanOrEqualTo($fin)) {
            $turnos[] = $inicio->format('H:i');
            $inicio->addMinutes(self::DURACION_MINUTOS);
        }

        return $turnos;
    }

    public function esEditable(): bool
    {
        return $this->estado === 'pendiente' && $this->fecha_hora->isFuture();
    }

    public function transicionesPermitidas(): array
    {
        return self::TRANSICIONES[$this->estado] ?? [];
    }

    public function cliente(): BelongsTo
    {
        return $this->belongsTo(Cliente::class);
    }

    public function vendedor(): BelongsTo
    {
        return $this->belongsTo(Vendedor::class);
    }

    public function scopeActivas(Builder $query): void
    {
        $query->whereIn('estado', self::ACTIVAS);
    }

    public function scopeDelDia(Builder $query, CarbonInterface $dia): void
    {
        $inicio = Carbon::instance($dia)->startOfDay();
        $fin = $inicio->copy()->addDay();

        $query->where('fecha_hora', '>=', $inicio)
            ->where('fecha_hora', '<', $fin);
    }

    public function scopeQueSeCruzan(Builder $query, $inicio, $fin): void
    {
        $query->where('estado', '!=', 'cancelada')
            ->where('fecha_hora', '<', $fin)
            ->where('fecha_hora_fin', '>', $inicio);
    }

    public function scopeVisiblesPara(Builder $query, User $usuario): void
    {
        if ($usuario->tieneRol('vendedor')) {
            $vendedorId = $usuario->vendedor()->value('id');
            $query->where('vendedor_id', $vendedorId ?? 0);
        }
    }
}
