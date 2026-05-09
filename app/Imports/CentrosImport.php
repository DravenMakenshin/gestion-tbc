<?php

namespace App\Imports;

use App\Models\Centro;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\ToCollection;

class CentrosImport implements ToCollection
{
    public function collection(Collection $rows)
    {
        foreach ($rows as $index => $row) {

            // Saltar encabezado
            if ($index == 0) {
                continue;
            }

            // Validar fila vacía
            if (empty($row[1])) {
                continue;
            }

            // Evitar duplicados
            $existe = Centro::where(
                'clave_centro_trabajo',
                $row[2]
            )->first();

            if ($existe) {
                continue;
            }

            Centro::create([
                'clave' => $row[0],
                'telebachillerato' => $row[1],
                'clave_centro_trabajo' => $row[2],
                'municipio' => $row[3],
                'encargado' => $row[4],
                'correo_encargado' => $row[5],
            ]);
        }
    }
}