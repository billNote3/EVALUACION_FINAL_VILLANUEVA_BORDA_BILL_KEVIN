<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('campanias', function (Blueprint $table) {
            $table->id();
            $table->foreignId('organizacion_id')->constrained('organizaciones')->cascadeOnDelete();
            $table->string('titulo', 150);
            $table->text('descripcion');
            $table->string('tipo_apoyo', 30)->index();
            $table->string('ubicacion', 150);
            $table->unsignedInteger('meta')->nullable();
            $table->string('unidad_meta', 30)->nullable();
            $table->date('fecha_limite')->nullable();
            $table->string('estado', 20)->default('abierta')->index();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('campanias');
    }
};
