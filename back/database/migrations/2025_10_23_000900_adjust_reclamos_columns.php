<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('reclamos')) {
            return;
        }

        Schema::table('reclamos', function (Blueprint $table) {
            if (! Schema::hasColumn('reclamos', 'creator_id')) {
                $table->foreignId('creator_id')
                    ->nullable()
                    ->after('id')
                    ->constrained('users')
                    ->nullOnDelete();
            }

            if (! Schema::hasColumn('reclamos', 'persona_id')) {
                $table->foreignId('persona_id')->after('creator_id')->constrained('personas')->onDelete('cascade');
            }

            if (! Schema::hasColumn('reclamos', 'agente_id')) {
                $table->foreignId('agente_id')->nullable()->after('persona_id')->constrained('users')->nullOnDelete();
            }

            if (! Schema::hasColumn('reclamos', 'reclamo_type_id')) {
                $table->foreignId('reclamo_type_id')->after('agente_id')->constrained('reclamo_types')->onDelete('cascade');
            }

            if (Schema::hasColumn('reclamos', 'titulo')) {
                $table->dropColumn('titulo');
            }

            if (Schema::hasColumn('reclamos', 'descripcion')) {
                $table->dropColumn('descripcion');
            }

            if (Schema::hasColumn('reclamos', 'estado')) {
                $table->dropColumn('estado');
            }

            if (! Schema::hasColumn('reclamos', 'detalle')) {
                $table->text('detalle')->nullable()->after('reclamo_type_id');
            }

            if (! Schema::hasColumn('reclamos', 'fecha_alta')) {
                $table->timestamp('fecha_alta')->nullable()->after('detalle');
            }

            if (! Schema::hasColumn('reclamos', 'status')) {
                $table->enum('status', ['creado', 'en_proceso', 'aceptado', 'rechazado', 'finalizado'])
                    ->default('creado')
                    ->after('fecha_alta');
            }

            if (! Schema::hasColumn('reclamos', 'pagado')) {
                $table->boolean('pagado')->default(false)->after('status');
            }
        });
    }

    public function down(): void
    {
        if (! Schema::hasTable('reclamos')) {
            return;
        }

        Schema::table('reclamos', function (Blueprint $table) {
            if (Schema::hasColumn('reclamos', 'pagado')) {
                $table->dropColumn('pagado');
            }

            if (Schema::hasColumn('reclamos', 'status')) {
                $table->dropColumn('status');
            }

            if (Schema::hasColumn('reclamos', 'fecha_alta')) {
                $table->dropColumn('fecha_alta');
            }

            if (Schema::hasColumn('reclamos', 'detalle')) {
                $table->dropColumn('detalle');
            }

            if (Schema::hasColumn('reclamos', 'reclamo_type_id')) {
                $table->dropForeign(['reclamo_type_id']);
                $table->dropColumn('reclamo_type_id');
            }

            if (Schema::hasColumn('reclamos', 'agente_id')) {
                $table->dropForeign(['agente_id']);
                $table->dropColumn('agente_id');
            }

            if (Schema::hasColumn('reclamos', 'persona_id')) {
                $table->dropForeign(['persona_id']);
                $table->dropColumn('persona_id');
            }

            if (Schema::hasColumn('reclamos', 'creator_id')) {
                $table->dropForeign(['creator_id']);
                $table->dropColumn('creator_id');
            }
        });
    }
};
