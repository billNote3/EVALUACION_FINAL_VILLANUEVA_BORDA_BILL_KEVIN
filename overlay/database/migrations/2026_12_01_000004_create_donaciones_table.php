<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('donaciones', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('campania_id')->constrained('campanias')->cascadeOnDelete();
            $table->string('tipo', 30);
            $table->string('descripcion', 255)->nullable();
            $table->decimal('cantidad', 10, 2);
            $table->string('unidad', 30);
            $table->string('estado', 20)->default('pendiente')->index();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('donaciones');
    }
};
