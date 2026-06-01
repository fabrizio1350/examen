<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Deporte extends Model
{
    use HasFactory;

    protected $table = 'deportes';
    protected $primaryKey = 'id_deporte';
    protected $fillable = ['nombre', 'descripcion'];

    // Relación: Un deporte tiene muchos equipos
    public function equipos()
    {
        return $this->hasMany(Equipo::class, 'id_deporte', 'id_deporte');
    }
}
