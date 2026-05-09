<?php

namespace App\Http\Controllers;

use App\Imports\AlumnosImport;
use App\Imports\CentrosImport;
use App\Models\Alumno;
use App\Models\Centro;
use App\Models\Materia;
use Maatwebsite\Excel\Facades\Excel;

class ImportController extends Controller
{
    public function importar()
    {
        Excel::import(
            new CentrosImport,
            storage_path('app/imports/CentrosTBC.xlsx')
        );

        Excel::import(
            new AlumnosImport,
            storage_path('app/imports/AlumnosTBC.xlsx')
        );

        $materias = [
            ['nombre' => 'Matemáticas', 'semestre' => 1],
            ['nombre' => 'Español', 'semestre' => 1],
            ['nombre' => 'Historia', 'semestre' => 1],
            ['nombre' => 'Biología', 'semestre' => 2],
            ['nombre' => 'Inglés', 'semestre' => 2],
            ['nombre' => 'Informática', 'semestre' => 2],
        ];

        foreach ($materias as $materia) {
            Materia::updateOrCreate(
                ['nombre' => $materia['nombre']],
                ['semestre' => $materia['semestre']]
            );
        }

        return 'Importación completada correctamente. Centros: '
            . Centro::count()
            . ' | Alumnos: '
            . Alumno::count()
            . ' | Materias: '
            . Materia::count();
    }
}