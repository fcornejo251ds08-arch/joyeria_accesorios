@props(['estado'])

@if ($estado === 'activo')
    <mark class="estado-activo">Activo</mark>
@else
    <mark class="estado-inactivo">Inactivo</mark>
@endif
