<?php

namespace Database\Seeders;

use App\Models\RoleModel;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use App\Models\UserRoleModel;

class UserRoleSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        UserRoleModel::truncate();
        DB::table('user_role')->truncate();

        // Asignar rol de Super Administrador
        $superAdmin = User::where('email', 'superadmin@example.com')->first();
        $superAdminRole = RoleModel::where('slug', 'super_administrador')->first();
        
        if ($superAdmin && $superAdminRole) {
            $superAdmin->syncRoles(['super_administrador']);
        }

        // Asignar rol de Administrador
        $admin = User::where('email', 'admin@example.com')->first();
        $adminRole = RoleModel::where('slug', 'administrador')->first();
        
        if ($admin && $adminRole) {
            $admin->syncRoles(['administrador']);
        }

        // Asignar rol de Asesor
        $asesor = User::where('email', 'asesor@example.com')->first();
        $asesorRole = RoleModel::where('slug', 'asesor')->first();
        
        if ($asesor && $asesorRole) {
            $asesor->syncRoles(['asesor']);
        }
    }
}
