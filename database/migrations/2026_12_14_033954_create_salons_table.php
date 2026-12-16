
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
        Schema::create('salons', function (Blueprint $table) {
            $table->id();

            // Relación con el usuario anfitrión
            $table->foreignId('anfitrion_id')
                ->constrained('users')
                ->restrictOnDelete();

            // Información del salón
            $table->string('nombre', 150);
            $table->text('descripcion')->nullable();
            $table->string('direccion');
            $table->unsignedInteger('capacidad');

            // Precio del alquiler por hora
            $table->decimal('precio_por_hora', 12, 2);

            // Estado del salón
            $table->boolean('activo')->default(true);

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('salons');
    }
};
