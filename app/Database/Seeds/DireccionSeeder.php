<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class DireccionSeeder extends Seeder
{
    public function run()
    {
        $db      = \Config\Database::connect();
        $builder = $db->table('usuarios_direccion');

        // Limpia la tabla antes de insertar los usuarios iniciales
        $builder->truncate();

        $ahora = date('Y-m-d H:i:s');

        $usuarios = [
            [
                'nombre'     => 'SUPERUSUARIO',
                'cargo'      => 'administrador',
                'email'      => 'root@servidor.edu.mx',
                'usuario'    => 'root',
                'password'   => password_hash('123456', PASSWORD_DEFAULT),
                'activo'     => 'SI',
                'created_at' => $ahora,
                'updated_at' => $ahora,
            ],

            [
                'nombre'     => 'DIRECCIÓN ESCOLAR',
                'cargo'      => 'DIRECTOR(A)',
                'email'      => 'direccion@escuela.edu.mx',
                'usuario'    => 'admin',
                'password'   => password_hash('123456', PASSWORD_DEFAULT),
                'activo'     => 'SI',
                'created_at' => $ahora,
                'updated_at' => $ahora,
            ],
            
            [
                'nombre'     => 'SUBDIRECCIÓN ACADÉMICA',
                'cargo'      => 'SUBDIRECTOR(A)',
                'email'      => 'subdireccion@escuela.edu.mx',
                'usuario'    => 'subdireccion',
                'password'   => password_hash('123456', PASSWORD_DEFAULT),
                'activo'     => 'SI',
                'created_at' => $ahora,
                'updated_at' => $ahora,
            ],

            [
                'nombre'     => 'AUXILIAR ACADÉMICO',
                'cargo'      => 'AUXILIAR',
                'email'      => 'auxiliar@escuela.edu.mx',
                'usuario'    => 'auxiliar',
                'password'   => password_hash('123456', PASSWORD_DEFAULT),
                'activo'     => 'SI',
                'created_at' => $ahora,
                'updated_at' => $ahora,
            ],
        ];

        $builder->insertBatch($usuarios);
    }
}
