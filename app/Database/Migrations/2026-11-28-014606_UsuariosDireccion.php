<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class UsuariosDireccion extends Migration
{
    
    public function up()
    {
        $this->forge->addField([
            'id_usuario' => [
                'type'           => 'SMALLINT',
                'constraint'     => 5,
                'unsigned'       => true,
                'auto_increment' => true,
            ],
            'nombre' => [
                'type'       => 'VARCHAR',
                'constraint' => 80,
                'null'       => false,
            ],
            'cargo' => [
                'type'       => 'VARCHAR',
                'constraint' => 50,
                'default'    => 'DIRECTOR(A)',
                'null'       => false,
            ],
            'email' => [
                'type'       => 'VARCHAR',
                'constraint' => 80,
                'default'    => '',
                'null'       => false,
            ],
            'usuario' => [
                'type'       => 'VARCHAR',
                'constraint' => 50,
                'null'       => false,
            ],
            'password' => [
                'type'       => 'VARCHAR',
                'constraint' => 255, // Longitud requerida para hashes seguros (bcrypt / argon2id)
                'null'       => false,
            ],
            'activo' => [
                'type'       => 'ENUM',
                'constraint' => ['SI', 'NO'],
                'default'    => 'SI',
                'null'       => false,
            ],
            'created_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
            'updated_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
        ]);

        $this->forge->addKey('id_usuario', true);
        $this->forge->addUniqueKey('usuario');
        $this->forge->createTable('usuarios_direccion');
    }

    public function down()
    {
        $this->forge->dropTable('usuarios_direccion');
    }
}
