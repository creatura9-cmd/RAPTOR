<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('categoria_repuesto', function (Blueprint $table) {
            $table->id();
            $table->string('nombre', 100);
            $table->string('slug', 120)->unique();
            $table->text('descripcion')->nullable();

            $table->foreignId('id_padre')
                ->nullable()
                ->constrained('categoria_repuesto')
                ->restrictOnDelete();

            $table->boolean('activo')->default(true);
            $table->unsignedSmallInteger('orden')->default(0);

            $table->timestamps();
        });

        $fecha = now();

        DB::table('categoria_repuesto')->insert([
            [
                'nombre' => 'Motor',
                'slug' => 'motor',
                'orden' => 1,
                'created_at' => $fecha,
                'updated_at' => $fecha,
            ],
            [
                'nombre' => 'Transmisión',
                'slug' => 'transmision',
                'orden' => 2,
                'created_at' => $fecha,
                'updated_at' => $fecha,
            ],
            [
                'nombre' => 'Frenos',
                'slug' => 'frenos',
                'orden' => 3,
                'created_at' => $fecha,
                'updated_at' => $fecha,
            ],
            [
                'nombre' => 'Eléctrico',
                'slug' => 'electrico',
                'orden' => 4,
                'created_at' => $fecha,
                'updated_at' => $fecha,
            ],
            [
                'nombre' => 'Combustible',
                'slug' => 'combustible',
                'orden' => 5,
                'created_at' => $fecha,
                'updated_at' => $fecha,
            ],
            [
                'nombre' => 'Suspensión',
                'slug' => 'suspension',
                'orden' => 6,
                'created_at' => $fecha,
                'updated_at' => $fecha,
            ],
            [
                'nombre' => 'Dirección',
                'slug' => 'direccion',
                'orden' => 7,
                'created_at' => $fecha,
                'updated_at' => $fecha,
            ],
            [
                'nombre' => 'Ruedas',
                'slug' => 'ruedas',
                'orden' => 8,
                'created_at' => $fecha,
                'updated_at' => $fecha,
            ],
            [
                'nombre' => 'Accesorios',
                'slug' => 'accesorios',
                'orden' => 9,
                'created_at' => $fecha,
                'updated_at' => $fecha,
            ],
        ]);
    }

    public function down(): void
    {
        Schema::dropIfExists('categoria_repuesto');
    }
};
