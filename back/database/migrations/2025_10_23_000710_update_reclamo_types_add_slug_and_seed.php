<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('reclamo_types')) {
            return;
        }

        Schema::table('reclamo_types', function (Blueprint $table) {
            if (! Schema::hasColumn('reclamo_types', 'slug')) {
                $table->string('slug')->after('nombre');
            }

            // Asegurar unicidad
            $table->unique('nombre', 'reclamo_types_nombre_unique');
            $table->unique('slug', 'reclamo_types_slug_unique');
        });

        // Poblar tipos básicos si no existen
        $now = now();
        $tipos = [
            ['nombre' => 'Reclamo de pagos', 'slug' => 'reclamo-de-pagos'],
            ['nombre' => 'Reclamo de liquidación', 'slug' => 'reclamo-de-liquidacion'],
            ['nombre' => 'Reconocimiento de IVA', 'slug' => 'reconocimiento-de-iva'],
            ['nombre' => 'Aumento de combustible', 'slug' => 'aumento-de-combustible'],
            ['nombre' => 'Otros motivos', 'slug' => 'otros-motivos'],
        ];

        foreach ($tipos as $tipo) {
            $exists = DB::table('reclamo_types')
                ->where('slug', $tipo['slug'])
                ->exists();

            if ($exists) {
                DB::table('reclamo_types')
                    ->where('slug', $tipo['slug'])
                    ->update([
                        'nombre' => $tipo['nombre'],
                        'updated_at' => $now,
                    ]);
            } else {
                DB::table('reclamo_types')->insert([
                    'nombre' => $tipo['nombre'],
                    'slug' => $tipo['slug'],
                    'created_at' => $now,
                    'updated_at' => $now,
                ]);
            }
        }
    }

    public function down(): void
    {
        if (! Schema::hasTable('reclamo_types')) {
            return;
        }

        Schema::table('reclamo_types', function (Blueprint $table) {
            if (Schema::hasColumn('reclamo_types', 'slug')) {
                $table->dropUnique('reclamo_types_slug_unique');
                $table->dropColumn('slug');
            }

            if (Schema::hasColumn('reclamo_types', 'nombre')) {
                $table->dropUnique('reclamo_types_nombre_unique');
            }
        });

        DB::table('reclamo_types')
            ->whereIn('slug', [
                'reclamo-de-pagos',
                'reclamo-de-liquidacion',
                'reconocimiento-de-iva',
                'aumento-de-combustible',
                'otros-motivos',
            ])
            ->delete();
    }
};
