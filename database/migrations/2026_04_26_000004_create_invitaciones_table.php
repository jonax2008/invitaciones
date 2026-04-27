<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('invitaciones', function (Blueprint $table) {
            $table->id();
            $table->foreignId('evento_id')->constrained('eventos')->onDelete('cascade');
            $table->foreignId('invitado_id')->constrained('invitados')->onDelete('cascade');
            $table->string('texto_portada');
            $table->text('mensaje_invitados');
            $table->string('nombre_cumpleanero');
            $table->string('url_foto_cumpleanero')->nullable();
            $table->enum('estado', ['confirmada', 'pendiente'])->default('pendiente');
            $table->timestamp('fecha_confirmacion')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('invitaciones');
    }
};
