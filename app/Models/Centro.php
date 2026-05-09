<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Centro extends Model
{
    protected $fillable = [
        'clave',
        'telebachillerato',
        'clave_centro_trabajo',
        'municipio',
        'encargado',
        'correo_encargado',
    ];

    public function alumnos()
    {
        return $this->hasMany(Alumno::class);
    }
}