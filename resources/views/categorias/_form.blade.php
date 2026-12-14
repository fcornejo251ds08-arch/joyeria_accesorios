<label>
    Nombre de la categoría
    <input type="text" name="nombre" value="{{ old('nombre', $categoria->nombre ?? '') }}" required maxlength="100" placeholder="Ej. Anillos, Collares, Pulseras">
</label>

<label>
    Descripción (opcional)
    <textarea name="descripcion" rows="3" maxlength="255" placeholder="Breve descripción de los artículos en esta categoría">{{ old('descripcion', $categoria->descripcion ?? '') }}</textarea>
</label>