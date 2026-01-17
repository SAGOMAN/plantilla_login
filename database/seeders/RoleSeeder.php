<?php

namespace Database\Seeders;

use App\Models\RoleModel;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class RoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('roles')->truncate();

        $roles = [
            [
                'name' => 'Super Administrador',
                'slug' => 'super_administrador',
                'description' => 'Rol con acceso completo al sistema',
                'is_active' => true,
            ],
            [
                'name' => 'Administrador',
                'slug' => 'administrador',
                'description' => 'Rol de administrador con permisos elevados',
                'is_active' => true,
            ],
            [
                'name' => 'Asesor',
                'slug' => 'asesor',
                'description' => 'Rol de asesor con permisos limitados',
                'is_active' => true,
            ],
        ];

        RoleModel::insert($roles);
    }
}
