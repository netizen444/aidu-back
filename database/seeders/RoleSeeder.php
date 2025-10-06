<?php

namespace Database\Seeders;

use App\Models\Role;
use Illuminate\Database\Seeder;

class RoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Role::create(['name' => 'super_admin', 'display_name' => 'Super Administrador']);
        Role::create(['name' => 'admin', 'display_name' => 'Administrador']);
        Role::create(['name' => 'cliente', 'display_name' => 'Cliente']);
    }
}
