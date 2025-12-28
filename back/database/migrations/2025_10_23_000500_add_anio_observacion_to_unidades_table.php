<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('unidades')) {
            return;
        }

        Schema::table('unidades', function (Blueprint $table) {
            if (! Schema::hasColumn('unidades', 'anio')) {
                $table->string('anio', 10)->nullable()->after('modelo');
            }

            if (! Schema::hasColumn('unidades', 'observacion')) {
                $table->text('observacion')->nullable()->after('anio');
            }
        });
    }

    public function down(): void
    {
        if (! Schema::hasTable('unidades')) {
            return;
        }

        Schema::table('unidades', function (Blueprint $table) {
            if (Schema::hasColumn('unidades', 'observacion')) {
                $table->dropColumn('observacion');
            }

            if (Schema::hasColumn('unidades', 'anio')) {
                $table->dropColumn('anio');
            }
        });
    }
};
