<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// Esta migración ya no aplica (escudo incluido en create_equipos_table).
// Se mantiene por compatibilidad pero no hace nada.
return new class extends Migration
{
    public function up(): void {}
    public function down(): void {}
};
