<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;

class UserSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::truncate();
        DB::table('users')->truncate();

        $users = [
            [
                'name' => 'Super Administrador',
                'email' => 'superadmin@example.com',
                'password' => Hash::make('12345678'),
            ],
            [
                'name' => 'Administrador',
                'email' => 'admin@example.com',
                'password' => Hash::make('12345678'),
            ],
            [
                'name' => 'Asesor',
                'email' => 'asesor@example.com',
                'password' => Hash::make('12345678'),
            ],
        ];

        User::insert($users);
    }
}
