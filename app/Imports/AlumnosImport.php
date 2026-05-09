<?php

namespace App\Imports;

use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Concerns\ToCollection;

class AlumnosImport implements ToCollection
{
    public function collection(Collection $rows)
    {
        foreach ($rows as $index => $row) {

            // Saltar encabezado
            if ($index == 0) {
                continue;
            }

            // Validar matrícula
            if (empty($row[0])) {
                continue;
            }

            // Buscar centro
            $centro = DB::table('centros')
                ->where('telebachillerato', trim((string) $row[1]))
                ->first();

            // IGNORAR fecha problemática
            $fecha = null;

            DB::table('alumnos')->updateOrInsert(

                [
                    'matricula' => trim((string) $row[0])
                ],

                [
                    'centro_id' => $centro?->id,
                    'estatus' => $row[2],
                    'nombre' => $row[3],
                    'paterno' => $row[4],
                    'materno' => $row[5],
                    'genero' => $row[6],
                    'generacion' => $row[7],
                    'municipio_residencia' => $row[8],
                    'pais_nacimiento' => $row[9],
                    'fecha_nacimiento' => $fecha,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]
            );
        }
    }
}