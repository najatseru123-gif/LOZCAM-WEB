<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class RolesUsuariosSeeder extends Seeder
{
    public function run(): void
    {
        // Insertar roles solo si no existen
        $rolesExistentes = DB::table('roles')->count();
        if ($rolesExistentes == 0) {
            DB::table('roles')->insert([
                ['id' => 1, 'nombre' => 'Admin'],
                ['id' => 2, 'nombre' => 'Cliente'],
                ['id' => 3, 'nombre' => 'Encargado'],
            ]);

            try {
                DB::statement("SELECT setval('roles_id_seq', (SELECT MAX(id) FROM roles))");
            } catch (Exception $e) {
                // Ignorar en MySQL
            }
        }

        // Insertar usuario administrador principal (solo si no existe)
        DB::table('usuarios')->updateOrInsert(
            ['email' => 'admin@lozcam.com'],
            [
                'nombre' => 'Admin General',
                'password' => Hash::make('123456'),
                'rol_id' => 1,
                'estado' => 'aprobado',
                'created_at' => now(),
                'updated_at' => now(),
            ]
        );

        // Insertar usuario administrador maestro (solo si no existe)
        DB::table('usuarios')->updateOrInsert(
            ['email' => 'cristallegendario@gmail.com'],
            [
                'nombre' => 'Administrador LOZCAM',
                'password' => Hash::make('acerazul@123'),
                'rol_id' => 1,
                'estado' => 'aprobado',
                'created_at' => now(),
                'updated_at' => now(),
            ]
        );

        // Insertar nuevo administrador (solo si no existe)
        DB::table('usuarios')->updateOrInsert(
            ['email' => 'brayandtmendoza@gmail.com'],
            [
                'nombre' => 'Brayan Mendoza',
                'password' => Hash::make('acerazul@123'),
                'rol_id' => 1,
                'estado' => 'aprobado',
                'created_at' => now(),
                'updated_at' => now(),
            ]
        );

        try {
            DB::statement("SELECT setval('usuarios_id_seq', (SELECT MAX(id) FROM usuarios))");
        } catch (Exception $e) {
            // Ignorar en MySQL
        }
    }
}
