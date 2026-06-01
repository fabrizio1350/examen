<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Equipo extends Model
{
    use HasFactory;

    protected $table = 'equipos';
    protected $primaryKey = 'id_equipo';
    protected $fillable = ['nombre', 'ciudad', 'fundacion', 'precio_membresia', 'escudo', 'id_deporte'];

    // Relación: Un equipo pertenece a un deporte
    public function deporte()
    {
        return $this->belongsTo(Deporte::class, 'id_deporte', 'id_deporte');
    }
}
