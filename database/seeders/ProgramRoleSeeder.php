<?php

namespace Database\Seeders;

use App\Models\ProgramModel;
use App\Models\RoleModel;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use App\Models\ProgramRoleModel;
class ProgramRoleSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Run the database seeds.
     */
    public function run(): void
    {   
        ProgramRoleModel::truncate();
        DB::table('program_role')->truncate();

        // Obtener el rol super_administrador
        $superAdminRole = RoleModel::where('slug', 'super_administrador')->first();

        if (!$superAdminRole) {
            return;
        }

        // Obtener todos los programas
        $programs = ProgramModel::all();

        // Asignar todos los programas al rol super_administrador
        foreach ($programs as $program) {
            $program->roles()->syncWithoutDetaching([$superAdminRole->id]);
        }
    }
}
