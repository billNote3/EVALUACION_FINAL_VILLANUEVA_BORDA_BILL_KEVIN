<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('voluntariados', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('campania_id')->constrained('campanias')->cascadeOnDelete();
            $table->string('disponibilidad', 100);
            $table->text('mensaje')->nullable();
            $table->string('estado', 20)->default('pendiente')->index();
            $table->timestamps();

            // Un voluntario solo se inscribe una vez por campaña
            $table->unique(['user_id', 'campania_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('voluntariados');
    }
};
