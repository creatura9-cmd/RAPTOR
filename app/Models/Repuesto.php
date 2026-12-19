<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Repuesto extends Model
{
    protected $table = 'repuesto';

    protected $fillable = [
        'nombre',
        'marca',
        'categoria',
        'precio',
        'codigo',
        'id_categoria',
        'costo_promedio',
        'stock_minimo',
        'stock_maximo',
        'activo',
    ];

    protected function casts(): array
    {
        return [
            'precio' => 'decimal:2',
            'costo_promedio' => 'decimal:2',
            'stock_minimo' => 'integer',
            'stock_maximo' => 'integer',
            'activo' => 'boolean',
        ];
    }

    public function categoriaRepuesto(): BelongsTo
    {
        return $this->belongsTo(
            CategoriaRepuesto::class,
            'id_categoria'
        );
    }
}
