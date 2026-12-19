<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class CategoriaRepuesto extends Model
{
    protected $table = 'categoria_repuesto';

    protected $fillable = [
        'nombre',
        'slug',
        'descripcion',
        'id_padre',
        'activo',
        'orden',
    ];

    protected function casts(): array
    {
        return [
            'activo' => 'boolean',
            'orden' => 'integer',
        ];
    }

    public function repuestos(): HasMany
    {
        return $this->hasMany(
            Repuesto::class,
            'id_categoria'
        );
    }

    public function padre(): BelongsTo
    {
        return $this->belongsTo(
            CategoriaRepuesto::class,
            'id_padre'
        );
    }

    public function subcategorias(): HasMany
    {
        return $this->hasMany(
            CategoriaRepuesto::class,
            'id_padre'
        );
    }
}
