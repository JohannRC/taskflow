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
        Schema::create('tareas', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('categoria_id');
            $table->unsignedBigInteger('usuario_id');
            $table->string('title');
            $table->text('description');
            $table->enum('status', ['pendiente', 'en_progreso', 'completada'])->default('pendiente');
            $table->timestamps();
            $table->softDeletes();

            /*
            Relación con la tabla de categorías
            */
            $table->foreign('categoria_id', 'fk_tareas_categoria')->references('id')->on('categoria')->onDelete('set null');
            $table->foreign('usuario_id', 'fk_tareas_usuario')->references('id')->on('usuarios')->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tareas');
    }
};
