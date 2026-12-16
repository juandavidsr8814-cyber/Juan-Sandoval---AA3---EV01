<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('reservas', function (Blueprint $table) {
            $table->id();

            // Relación con el salón reservado
            $table->foreignId('salon_id')
                ->constrained('salons')
                ->restrictOnDelete();

            // Relación con el cliente que solicita la reserva
            $table->foreignId('cliente_id')
                ->constrained('users')
                ->restrictOnDelete();

            // Periodo de la reserva
            $table->dateTime('fecha_hora_inicio');
            $table->dateTime('fecha_hora_fin');

            // Estado de la solicitud
            $table->string('estado', 20)->default('pendiente');

            // Valores económicos de la reserva
            $table->decimal('precio_por_hora', 12, 2);
            $table->decimal('total', 12, 2);

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('reservas');
    }
};
