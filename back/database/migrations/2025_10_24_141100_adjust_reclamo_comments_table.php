<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('reclamo_comments')) {
            return;
        }

        Schema::table('reclamo_comments', function (Blueprint $table) {
            if (! Schema::hasColumn('reclamo_comments', 'creator_id')) {
                $table->foreignId('creator_id')->nullable()->after('reclamo_id')->constrained('users')->nullOnDelete();
            }

            if (! Schema::hasColumn('reclamo_comments', 'sender_type')) {
                $table->string('sender_type', 50)->nullable()->after('creator_id');
            }

            if (! Schema::hasColumn('reclamo_comments', 'sender_persona_id')) {
                $table->foreignId('sender_persona_id')->nullable()->after('sender_type')->constrained('personas')->nullOnDelete();
            }

            if (! Schema::hasColumn('reclamo_comments', 'sender_user_id')) {
                $table->foreignId('sender_user_id')->nullable()->after('sender_persona_id')->constrained('users')->nullOnDelete();
            }

            if (! Schema::hasColumn('reclamo_comments', 'message')) {
                $table->text('message')->nullable()->after('sender_user_id');
            }

            if (! Schema::hasColumn('reclamo_comments', 'meta')) {
                $table->json('meta')->nullable()->after('message');
            }

            // Columnas antiguas no usadas: user_id, contenido
            if (Schema::hasColumn('reclamo_comments', 'user_id')) {
                $table->dropForeign(['user_id']);
                $table->dropColumn('user_id');
            }

            if (Schema::hasColumn('reclamo_comments', 'contenido')) {
                $table->dropColumn('contenido');
            }
        });
    }

    public function down(): void
    {
        if (! Schema::hasTable('reclamo_comments')) {
            return;
        }

        Schema::table('reclamo_comments', function (Blueprint $table) {
            if (Schema::hasColumn('reclamo_comments', 'meta')) {
                $table->dropColumn('meta');
            }
            if (Schema::hasColumn('reclamo_comments', 'message')) {
                $table->dropColumn('message');
            }
            if (Schema::hasColumn('reclamo_comments', 'sender_user_id')) {
                $table->dropForeign(['sender_user_id']);
                $table->dropColumn('sender_user_id');
            }
            if (Schema::hasColumn('reclamo_comments', 'sender_persona_id')) {
                $table->dropForeign(['sender_persona_id']);
                $table->dropColumn('sender_persona_id');
            }
            if (Schema::hasColumn('reclamo_comments', 'sender_type')) {
                $table->dropColumn('sender_type');
            }
            if (Schema::hasColumn('reclamo_comments', 'creator_id')) {
                $table->dropForeign(['creator_id']);
                $table->dropColumn('creator_id');
            }

            // Opcional: restaurar columnas antiguas
            if (! Schema::hasColumn('reclamo_comments', 'user_id')) {
                $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            }
            if (! Schema::hasColumn('reclamo_comments', 'contenido')) {
                $table->text('contenido')->nullable();
            }
        });
    }
};
