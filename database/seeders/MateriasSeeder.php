<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class MateriasSeeder extends Seeder
{
    public function run(): void
    {
        $materias = [
            ['nombre' => 'Matemáticas', 'semestre' => 1],
            ['nombre' => 'Español', 'semestre' => 1],
            ['nombre' => 'Historia', 'semestre' => 1],
            ['nombre' => 'Biología', 'semestre' => 2],
            ['nombre' => 'Inglés', 'semestre' => 2],
            ['nombre' => 'Informática', 'semestre' => 2],
        ];

        foreach ($materias as $materia) {
            DB::table('materias')->updateOrInsert(
                ['nombre' => $materia['nombre']],
                [
                    'semestre' => $materia['semestre'],
                    'created_at' => now(),
                    'updated_at' => now(),
                ]
            );
        }
    }
}