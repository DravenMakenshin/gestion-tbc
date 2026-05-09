<?php

namespace App\Http\Controllers;

use App\Models\Alumno;
use Illuminate\Http\Request;

class AlumnoController extends Controller
{
    public function index(Request $request)
    {
        $buscar = $request->buscar;

        $alumnos = Alumno::with('centro')
            ->when($buscar, function ($query) use ($buscar) {

                $query->where('nombre', 'like', "%{$buscar}%")
                    ->orWhere('paterno', 'like', "%{$buscar}%")
                    ->orWhere('matricula', 'like', "%{$buscar}%");

            })
            ->paginate(10);

        return view('alumnos.index', compact('alumnos'));
    }

    public function show($id)
    {
        $alumno = Alumno::with('centro')
            ->findOrFail($id);

        return view('alumnos.show', compact('alumno'));
    }

    public function edit($id)
    {
        $alumno = Alumno::findOrFail($id);

        return view('alumnos.edit', compact('alumno'));
    }

    public function update(Request $request, $id)
    {
        $alumno = Alumno::findOrFail($id);

        $alumno->update([
            'estatus' => $request->estatus,
            'nombre' => $request->nombre,
            'paterno' => $request->paterno,
            'materno' => $request->materno,
            'genero' => $request->genero,
        ]);

        return redirect('/alumnos')
            ->with('success', 'Alumno actualizado');
    }
    public function json($id)
{
    $alumno = Alumno::with(['centro', 'calificaciones.materia'])
        ->findOrFail($id);

    return response()->json([
        'id' => $alumno->id,
        'matricula' => $alumno->matricula,
        'nombre' => $alumno->nombre . ' ' . $alumno->paterno . ' ' . $alumno->materno,
        'estatus' => $alumno->estatus,
        'genero' => $alumno->genero,
        'generacion' => $alumno->generacion,
        'centro' => $alumno->centro?->telebachillerato,
        'calificaciones' => $alumno->calificaciones->map(function ($calificacion) {
            return [
                'materia' => $calificacion->materia?->nombre,
                'parcial_1' => $calificacion->parcial_1,
                'parcial_2' => $calificacion->parcial_2,
                'parcial_3' => $calificacion->parcial_3,
                'promedio' => $calificacion->promedio,
                'estatus' => $calificacion->estatus,
            ];
        }),
    ]);
}
}