<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Alumno extends Model
{
    protected $fillable = [

        'matricula',
        'centro_id',
        'estatus',
        'nombre',
        'paterno',
        'materno',
        'genero',
        'generacion',
        'municipio_residencia',
        'pais_nacimiento',
        'fecha_nacimiento',

    ];

    public function centro()
    {
        return $this->belongsTo(Centro::class);
    }

    public function calificaciones()
    {
        return $this->hasMany(Calificacion::class);
    }
}