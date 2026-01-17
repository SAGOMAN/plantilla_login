<?php

namespace Database\Seeders;

use App\Models\ProgramModel;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ProgramSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('programs')->truncate();
        $programs = [
            [
                'name' => 'Usuarios',
                'slug' => 'usuarios',
                'description' => 'Gestión de usuarios del sistema',
                'icon' => 'users',
                'route' => '/usuarios',
                'order' => 1,
                'is_active' => true,
                'is_static' => true,
            ],
            [
                'name' => 'Programas',
                'slug' => 'programas',
                'description' => 'Gestión de programas del sistema',
                'icon' => 'apps',
                'route' => '/programas',
                'order' => 2,
                'is_active' => true,
                'is_static' => true,
            ],
            [
                'name' => 'Roles',
                'slug' => 'roles',
                'description' => 'Gestión de roles del sistema',
                'icon' => 'shield',
                'route' => '/roles',
                'order' => 3,
                'is_active' => true,
                'is_static' => true,
            ],
        ];

        foreach ($programs as $programData) {
            ProgramModel::updateOrCreate(
                ['slug' => $programData['slug']],
                $programData
            );
        }
    }
}
