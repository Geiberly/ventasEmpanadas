<?php
namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;

class RolesAndUsersSeeder extends Seeder
{
    public function run(): void
    {
        $admin  = Role::firstOrCreate(['name' => 'administrador']);
        $cajera = Role::firstOrCreate(['name' => 'cajera']);

        $adminUser = User::firstOrCreate(
            ['email' => 'admin@ventas.test'],
            ['name' => 'Admin', 'password' => Hash::make('password')]
        );
        $adminUser->syncRoles([$admin]);

        $cashierUser = User::firstOrCreate(
            ['email' => 'cajera@ventas.test'],
            ['name' => 'Cajera', 'password' => Hash::make('password')]
        );
        $cashierUser->syncRoles([$cajera]);
    }
}
