<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Puesto;

class PuestoSeeder extends Seeder
{
    public function run(): void
    {
        Puesto::create([
            'puesto' => 'Programador',
        ]);

        Puesto::create([
            'puesto' => 'Analista',
        ]);

        Puesto::create([
            'puesto' => 'Calidad',
        ]);
    }
}