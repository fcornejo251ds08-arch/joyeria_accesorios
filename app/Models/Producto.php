<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Producto extends Model
{
    use HasFactory;

    protected $fillable = [
        'categoria_id',
        'codigo',
        'nombre',
        'material',
        'precio',
        'stock',
        'estado',
    ];

    public const MATERIALES = [
        'Oro',
        'Plata 925',
        'Acero',
        'Fantasía',
    ];

    protected function casts(): array
    {
        return ['precio' => 'decimal:2'];
    }

    public function categoria(): BelongsTo
    {
        return $this->belongsTo(Categoria::class);
    }

    public function ventas(): HasMany
    {
        return $this->hasMany(Venta::class);
    }
}