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
            if (! Schema::hasColumn('reclamos', 'pagado')) {
                $table->boolean('pagado')->default(false)->after('estado');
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
        });
    }
};
