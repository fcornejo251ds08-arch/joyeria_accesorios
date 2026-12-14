<div class="grid">
    <label>
        Categoría
        <select name="categoria_id" required>
            <option value="">Selecciona una categoría</option>
            @foreach ($categorias as $categoria)
                <option value="{{ $categoria->id }}"
                    @selected(old('categoria_id', $producto?->categoria_id) == $categoria->id)>
                    {{ $categoria->nombre }}
                </option>
            @endforeach
        </select>
        @error('categoria_id') <small style="color:#b3261e;">{{ $message }}</small> @enderror
    </label>

    <label>
        Código SKU
        <input type="text" name="codigo"
               value="{{ old('codigo', $producto?->codigo) }}"
               placeholder="Ej. JOY-001" required>
        @error('codigo') <small style="color:#b3261e;">{{ $message }}</small> @enderror
    </label>
</div>

<label>
    Nombre de la joya o accesorio
    <input type="text" name="nombre"
           value="{{ old('nombre', $producto?->nombre) }}"
           placeholder="Ej. Collar tejido de plata" required>
    @error('nombre') <small style="color:#b3261e;">{{ $message }}</small> @enderror
</label>

<div class="grid">
    <label>
        Material
        <select name="material" required>
            <option value="">Selecciona un material</option>
            @foreach (\App\Models\Producto::MATERIALES as $mat)
                <option value="{{ $mat }}"
                    @selected(old('material', $producto?->material) === $mat)>
                    {{ $mat }}
                </option>
            @endforeach
        </select>
        @error('material') <small style="color:#b3261e;">{{ $message }}</small> @enderror
    </label>

    <label>
        Precio (S/)
        <input type="number" name="precio" step="0.01" min="0"
               value="{{ old('precio', $producto?->precio) }}"
               placeholder="0.00" required>
        @error('precio') <small style="color:#b3261e;">{{ $message }}</small> @enderror
    </label>
</div>

<div class="grid">
    <label>
        Stock disponible
        <input type="number" name="stock" min="0"
               value="{{ old('stock', $producto?->stock ?? 0) }}" required>
        @error('stock') <small style="color:#b3261e;">{{ $message }}</small> @enderror
    </label>

    <label>
        Estado
        <select name="estado" required>
            <option value="activo"   @selected(old('estado', $producto?->estado ?? 'activo') === 'activo')>Activo</option>
            <option value="inactivo" @selected(old('estado', $producto?->estado) === 'inactivo')>Inactivo</option>
        </select>
        @error('estado') <small style="color:#b3261e;">{{ $message }}</small> @enderror
    </label>
</div>