<div class="grid">
    <label>
        Cliente
        <select name="cliente_id" required>
            <option value="">Selecciona un cliente</option>
            @foreach ($clientes as $cliente)
                <option value="{{ $cliente->id }}"
                    @selected((string) old('cliente_id', $reserva->cliente_id ?? $clienteId) === (string) $cliente->id)>
                    {{ $cliente->apellidos }}, {{ $cliente->nombres }} — {{ $cliente->dni }}
                </option>
            @endforeach
        </select>
        @error('cliente_id') <small>{{ $message }}</small> @enderror
    </label>

    @if (auth()->user()->tieneRol('administrador'))
        <label>
            Vendedor
            <select name="vendedor_id" required>
                <option value="">Selecciona un vendedor</option>
                @foreach ($vendedores as $vendedor)
                    <option value="{{ $vendedor->id }}"
                        @selected((string) old('vendedor_id', $reserva->vendedor_id ?? '') === (string) $vendedor->id)>
                        {{ $vendedor->apellidos }}, {{ $vendedor->nombres }}
                    </option>
                @endforeach
            </select>
            @error('vendedor_id') <small>{{ $message }}</small> @enderror
        </label>
    @else
        <input type="hidden" name="vendedor_id" value="{{ $vendedores->first()?->id }}">
        <label>Vendedor
            <input value="{{ $vendedores->first() ? $vendedores->first()->nombres.' '.$vendedores->first()->apellidos : 'Sin ficha activa' }}" disabled>
        </label>
        @error('vendedor_id') <small>{{ $message }}</small> @enderror
    @endif
</div>

<div class="grid">
    <label>
        Fecha
        <input type="date" name="fecha" value="{{ old('fecha', $fecha ?? '') }}" min="{{ today()->toDateString() }}" required>
        @error('fecha') <small>{{ $message }}</small> @enderror
    </label>

    <label>
        Hora de inicio
        <select name="hora" required>
            <option value="">Selecciona un turno</option>
            @foreach (\App\Models\Reserva::turnos() as $turno)
                <option value="{{ $turno }}" @selected(old('hora', $hora ?? '') === $turno)>{{ $turno }}</option>
            @endforeach
        </select>
        @error('hora') <small>{{ $message }}</small> @enderror
    </label>
</div>

<label>
    Motivo de la asesoría
    <input name="motivo" maxlength="200" value="{{ old('motivo', $reserva->motivo ?? '') }}"
           placeholder="Ej. Diseño de anillo de compromiso" required>
    @error('motivo') <small>{{ $message }}</small> @enderror
</label>
