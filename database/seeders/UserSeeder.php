<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $adminRoleId = DB::table('roles')->where('nombre', 'administrador')->value('id');

        DB::table('users')->updateOrInsert(
            ['email' => 'admin@blckco.test'],
            [
                'name' => 'Administrador',
                'email' => 'admin@blckco.test',
                'password' => Hash::make('Cambiar_2026*'),
                'role_id' => $adminRoleId,
                'activo' => true,
                'email_verified_at' => now(),
                'created_at' => now(),
                'updated_at' => now(),
            ]
        );
    }
}