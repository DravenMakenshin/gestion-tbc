<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Materia extends Model
{
    protected $fillable = [
        'nombre',
        'semestre',
    ];

    public function calificaciones()
    {
        return $this->hasMany(Calificacion::class);
    }
}