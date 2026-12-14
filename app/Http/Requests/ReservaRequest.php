<?php

namespace App\Http\Requests;

use App\Models\Reserva;
use Carbon\Carbon;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

abstract class ReservaRequest extends FormRequest
{
    protected function prepareForValidation(): void
    {
        if ($this->filled('fecha') && $this->filled('hora')) {
            $this->merge(['fecha_hora' => $this->input('fecha').' '.$this->input('hora')]);
        }

        $usuario = $this->user();
        if ($usuario?->tieneRol('vendedor') && $usuario->vendedor) {
            $this->merge(['vendedor_id' => $usuario->vendedor->id]);
        }
    }

    public function authorize(): bool
    {
        return $this->user()?->tieneRol('administrador', 'vendedor') ?? false;
    }

    public function rules(): array
    {
        return [
            'cliente_id' => ['required', 'exists:clientes,id'],
            'vendedor_id' => ['required', Rule::exists('vendedores', 'id')->where('activo', true)],
            'fecha' => ['required', 'date_format:Y-m-d'],
            'hora' => ['required', Rule::in(Reserva::turnos())],
            'fecha_hora' => ['sometimes', 'date', 'after:now'],
            'motivo' => ['required', 'string', 'max:200'],
        ];
    }

    public function messages(): array
    {
        return [
            'cliente_id.required' => 'Selecciona un cliente.',
            'cliente_id.exists' => 'El cliente seleccionado no existe.',
            'vendedor_id.required' => 'Selecciona un vendedor.',
            'vendedor_id.exists' => 'El vendedor debe estar activo.',
            'fecha.required' => 'Selecciona la fecha de la reserva.',
            'fecha.date_format' => 'La fecha debe tener un formato válido.',
            'hora.required' => 'Selecciona un horario.',
            'hora.in' => 'Selecciona un turno disponible entre las 08:00 y las 11:30.',
            'fecha_hora.after' => 'La reserva debe programarse en una fecha y hora futuras.',
            'motivo.required' => 'Indica el motivo de la asesoría.',
            'motivo.max' => 'El motivo no debe superar los 200 caracteres.',
        ];
    }

    public function after(): array
    {
        return [
            function (Validator $validator): void {
                if ($validator->errors()->hasAny(['fecha', 'hora', 'fecha_hora', 'cliente_id', 'vendedor_id'])) {
                    return;
                }

                $inicio = Carbon::createFromFormat(
                    '!Y-m-d H:i',
                    $this->input('fecha').' '.$this->input('hora'),
                    config('app.timezone')
                );
                $fin = $inicio->copy()->addMinutes(Reserva::DURACION_MINUTOS);
                $actual = $this->route('reserva');
                $consulta = Reserva::query()->queSeCruzan($inicio, $fin)
                    ->when($actual, fn ($query) => $query->where('id', '!=', $actual->getKey()));

                if ((clone $consulta)->where('vendedor_id', $this->input('vendedor_id'))->exists()) {
                    $validator->errors()->add('hora', 'El vendedor ya tiene una reserva en ese horario.');
                }

                if ((clone $consulta)->where('cliente_id', $this->input('cliente_id'))->exists()) {
                    $validator->errors()->add('hora', 'El cliente ya tiene una reserva en ese horario.');
                }
            },
        ];
    }
}
