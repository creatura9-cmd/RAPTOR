<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('repuesto', function (Blueprint $table) {
            $table->string('codigo', 30)->nullable()->unique();

            $table->unsignedBigInteger('id_categoria')->nullable();
            $table->index('id_categoria');

            $table->decimal('costo_promedio', 12, 2)->default(0);

            $table->unsignedInteger('stock_minimo')->default(0);
            $table->unsignedInteger('stock_maximo')->default(0);

            $table->boolean('activo')->default(true);
        });

        // Asignar códigos únicos a los repuestos existentes.
        $repuestos = DB::table('repuesto')
            ->orderBy('id')
            ->get(['id', 'categoria']);

        $categorias = DB::table('categoria_repuesto')
            ->pluck('id', 'slug');

        $equivalencias = [
            'motor' => 'motor',
            'transmision' => 'transmision',
            'frenos' => 'frenos',
            'electrico' => 'electrico',
            'combustible' => 'combustible',
            'suspension' => 'suspension',
            'direccion' => 'direccion',
            'ruedas' => 'ruedas',
            'accesorios' => 'accesorios',
        ];

        foreach ($repuestos as $repuesto) {
            $slug = $equivalencias[$repuesto->categoria] ?? null;

            DB::table('repuesto')
                ->where('id', $repuesto->id)
                ->update([
                    'codigo' => 'REP-' . str_pad(
                        (string) $repuesto->id,
                        6,
                        '0',
                        STR_PAD_LEFT
                    ),
                    'id_categoria' => $slug ? ($categorias[$slug] ?? null) : null,
                ]);
        }
    }

    public function down(): void
    {
        Schema::table('repuesto', function (Blueprint $table) {
            $table->dropIndex(['id_categoria']);
            $table->dropUnique(['codigo']);

            $table->dropColumn([
                'codigo',
                'id_categoria',
                'costo_promedio',
                'stock_minimo',
                'stock_maximo',
                'activo',
            ]);
        });
    }
};
