<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('duenos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('persona_id')->constrained('personas')->onDelete('cascade');
            $table->string('nombreapellido')->default('Sin nombre');
            $table->date('fecha_nacimiento')->nullable();
            $table->string('cuil')->nullable();
            $table->string('cuil_cobrador')->nullable();
            $table->string('cbu_alias')->nullable();
            $table->string('email')->nullable();
            $table->string('telefono')->nullable();
            $table->text('observaciones')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('duenos');
    }
};
