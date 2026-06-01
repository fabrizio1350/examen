<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('equipos', function (Blueprint $table) {
            $table->id('id_equipo');
            $table->string('nombre', 100);
            $table->string('ciudad', 100);
            $table->year('fundacion');
            $table->decimal('precio_membresia', 10, 2);
            $table->string('escudo', 255)->nullable();
            $table->unsignedBigInteger('id_deporte');
            $table->timestamps();

            $table->foreign('id_deporte')
                  ->references('id_deporte')
                  ->on('deportes')
                  ->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('equipos');
    }
};
