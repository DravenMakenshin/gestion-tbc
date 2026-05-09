<?php

namespace App\Http\Controllers;

use App\Imports\AlumnosImport;
use App\Imports\CentrosImport;
use App\Models\Alumno;
use App\Models\Centro;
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

        return 'Importación completada correctamente. Centros: '
            . Centro::count()
            . ' | Alumnos: '
            . Alumno::count();
    }
}