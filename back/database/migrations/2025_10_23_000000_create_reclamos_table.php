<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('reclamos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('creator_id')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('persona_id')->constrained('personas')->onDelete('cascade');
            $table->foreignId('agente_id')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('reclamo_type_id')->constrained('reclamo_types')->onDelete('cascade');
            $table->text('detalle')->nullable();
            $table->timestamp('fecha_alta')->nullable();
            $table->enum('status', ['creado', 'en_proceso', 'aceptado', 'rechazado', 'finalizado'])->default('creado');
            $table->boolean('pagado')->default(false);
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('reclamos');
    }
};
