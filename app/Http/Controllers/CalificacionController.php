<?php

namespace App\Http\Controllers;

use App\Models\Alumno;
use App\Models\Materia;
use App\Models\Calificacion;
use Illuminate\Http\Request;

class CalificacionController extends Controller
{
    public function index()
    {
        $alumnos = Alumno::orderBy('nombre')->get();

        $materias = Materia::orderBy('nombre')->get();

        return view(
            'calificaciones.index',
            compact('alumnos', 'materias')
        );
    }

    public function store(Request $request)
    {
        $request->validate([

            'alumno_id' => 'required|exists:alumnos,id',

            'materia_id' => 'required|exists:materias,id',

            'parcial_1' => 'required|numeric|min:0|max:10',

            'parcial_2' => 'required|numeric|min:0|max:10',

            'parcial_3' => 'required|numeric|min:0|max:10',

        ]);

        $promedio = round(

            (
                $request->parcial_1
                + $request->parcial_2
                + $request->parcial_3
            ) / 3,

            2

        );

        $estatus = $promedio >= 6
            ? 'Aprobado'
            : 'Reprobado';

        $calificacion = Calificacion::updateOrCreate(

            [
                'alumno_id' => $request->alumno_id,
                'materia_id' => $request->materia_id,
            ],

            [
                'parcial_1' => $request->parcial_1,
                'parcial_2' => $request->parcial_2,
                'parcial_3' => $request->parcial_3,
                'promedio' => $promedio,
                'estatus' => $estatus,
            ]

        );

        return response()->json([

            'success' => true,

            'message' => 'Calificación guardada correctamente',

            'calificacion' => $calificacion

        ]);
    }
}