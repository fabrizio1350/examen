<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('carritos', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id');
            $table->unsignedBigInteger('id_equipo');
            $table->integer('cantidad')->default(1);
            $table->timestamps();

            $table->foreign('user_id')
                  ->references('id')
                  ->on('users')
                  ->onDelete('cascade');

            $table->foreign('id_equipo')
                  ->references('id_equipo')
                  ->on('equipos')
                  ->onDelete('cascade');

            $table->unique(['user_id', 'id_equipo']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('carritos');
    }
};
