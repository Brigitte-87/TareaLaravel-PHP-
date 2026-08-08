<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Empleado;

class EmpleadoSeeder extends Seeder
{
    public function run(): void
    {
        Empleado::create([
            'codigo' => 'E001',
            'nombres' => 'Nelly',
            'apellidos' => 'Lopez',
            'direccion' => 'Zona 1, Guatemala',
            'telefono' => '55551234',
            'fecha_nacimiento' => '1998-07-04',
            'id_puesto' => 1,
        ]);

        Empleado::create([
            'codigo' => 'E002',
            'nombres' => 'Carlos',
            'apellidos' => 'Ramirez',
            'direccion' => 'Zona 2, Guatemala',
            'telefono' => '55552345',
            'fecha_nacimiento' => '1995-03-15',
            'id_puesto' => 2,
        ]);

        Empleado::create([
            'codigo' => 'E003',
            'nombres' => 'Andrea',
            'apellidos' => 'Morales',
            'direccion' => 'Zona 3, Guatemala',
            'telefono' => '55553456',
            'fecha_nacimiento' => '1997-11-22',
            'id_puesto' => 3,
        ]);

        Empleado::create([
            'codigo' => 'E004',
            'nombres' => 'Luis',
            'apellidos' => 'Gonzalez',
            'direccion' => 'Zona 4, Guatemala',
            'telefono' => '55554567',
            'fecha_nacimiento' => '1993-05-10',
            'id_puesto' => 1,
        ]);

        Empleado::create([
            'codigo' => 'E005',
            'nombres' => 'Maria',
            'apellidos' => 'Hernandez',
            'direccion' => 'Zona 5, Guatemala',
            'telefono' => '55555678',
            'fecha_nacimiento' => '1999-02-08',
            'id_puesto' => 2,
        ]);

        Empleado::create([
            'codigo' => 'E006',
            'nombres' => 'Pedro',
            'apellidos' => 'Castillo',
            'direccion' => 'Zona 6, Guatemala',
            'telefono' => '55556789',
            'fecha_nacimiento' => '1991-09-17',
            'id_puesto' => 3,
        ]);

        Empleado::create([
            'codigo' => 'E007',
            'nombres' => 'Sofia',
            'apellidos' => 'Mendez',
            'direccion' => 'Zona 7, Guatemala',
            'telefono' => '55557890',
            'fecha_nacimiento' => '2000-01-25',
            'id_puesto' => 1,
        ]);

        Empleado::create([
            'codigo' => 'E008',
            'nombres' => 'Diego',
            'apellidos' => 'Vasquez',
            'direccion' => 'Zona 8, Guatemala',
            'telefono' => '55558901',
            'fecha_nacimiento' => '1996-06-12',
            'id_puesto' => 2,
        ]);

        Empleado::create([
            'codigo' => 'E009',
            'nombres' => 'Gabriela',
            'apellidos' => 'Ruiz',
            'direccion' => 'Zona 9, Guatemala',
            'telefono' => '55559012',
            'fecha_nacimiento' => '1994-12-03',
            'id_puesto' => 3,
        ]);

        Empleado::create([
            'codigo' => 'E010',
            'nombres' => 'Fernando',
            'apellidos' => 'Santos',
            'direccion' => 'Zona 10, Guatemala',
            'telefono' => '55550123',
            'fecha_nacimiento' => '1992-04-18',
            'id_puesto' => 1,
        ]);

        Empleado::create([
            'codigo' => 'E011',
            'nombres' => 'Paola',
            'apellidos' => 'Garcia',
            'direccion' => 'Zona 11, Guatemala',
            'telefono' => '55551235',
            'fecha_nacimiento' => '1998-08-14',
            'id_puesto' => 2,
        ]);

        Empleado::create([
            'codigo' => 'E012',
            'nombres' => 'Mario',
            'apellidos' => 'Reyes',
            'direccion' => 'Zona 12, Guatemala',
            'telefono' => '55552346',
            'fecha_nacimiento' => '1990-10-07',
            'id_puesto' => 3,
        ]);

        Empleado::create([
            'codigo' => 'E013',
            'nombres' => 'Daniela',
            'apellidos' => 'Ortega',
            'direccion' => 'Zona 13, Guatemala',
            'telefono' => '55553457',
            'fecha_nacimiento' => '2001-03-30',
            'id_puesto' => 1,
        ]);

        Empleado::create([
            'codigo' => 'E014',
            'nombres' => 'Jorge',
            'apellidos' => 'Flores',
            'direccion' => 'Zona 14, Guatemala',
            'telefono' => '55554568',
            'fecha_nacimiento' => '1995-07-21',
            'id_puesto' => 2,
        ]);

        Empleado::create([
            'codigo' => 'E015',
            'nombres' => 'Valeria',
            'apellidos' => 'Cabrera',
            'direccion' => 'Zona 15, Guatemala',
            'telefono' => '55555679',
            'fecha_nacimiento' => '1999-11-09',
            'id_puesto' => 3,
        ]);

        Empleado::create([
            'codigo' => 'E016',
            'nombres' => 'Ricardo',
            'apellidos' => 'Alvarez',
            'direccion' => 'Zona 16, Guatemala',
            'telefono' => '55556780',
            'fecha_nacimiento' => '1993-01-16',
            'id_puesto' => 1,
        ]);

        Empleado::create([
            'codigo' => 'E017',
            'nombres' => 'Lucia',
            'apellidos' => 'Pineda',
            'direccion' => 'Zona 17, Guatemala',
            'telefono' => '55557891',
            'fecha_nacimiento' => '1997-05-27',
            'id_puesto' => 2,
        ]);

        Empleado::create([
            'codigo' => 'E018',
            'nombres' => 'Alejandro',
            'apellidos' => 'Montenegro',
            'direccion' => 'Zona 18, Guatemala',
            'telefono' => '55558902',
            'fecha_nacimiento' => '1994-09-05',
            'id_puesto' => 3,
        ]);

        Empleado::create([
            'codigo' => 'E019',
            'nombres' => 'Claudia',
            'apellidos' => 'Marroquin',
            'direccion' => 'Zona 19, Guatemala',
            'telefono' => '55559013',
            'fecha_nacimiento' => '1996-02-19',
            'id_puesto' => 1,
        ]);

        Empleado::create([
            'codigo' => 'E020',
            'nombres' => 'Roberto',
            'apellidos' => 'Estrada',
            'direccion' => 'Zona 21, Guatemala',
            'telefono' => '55550124',
            'fecha_nacimiento' => '1992-12-28',
            'id_puesto' => 2,
        ]);
    }
}