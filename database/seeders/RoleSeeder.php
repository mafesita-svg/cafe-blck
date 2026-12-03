<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class RoleSeeder extends Seeder
{
    public function run(): void
    {
        $roles = [
            ['nombre' => 'administrador', 'descripcion' => 'Acceso total al sistema'],
            ['nombre' => 'cajero', 'descripcion' => 'Gestión de pedidos, cuentas y pagos'],
            ['nombre' => 'mesero', 'descripcion' => 'Toma de pedidos y atención de mesas'],
        ];

        foreach ($roles as $role) {
            DB::table('roles')->updateOrInsert(
                ['nombre' => $role['nombre']],
                $role
            );
        }
    }
}