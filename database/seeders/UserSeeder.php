<?php

namespace Database\Seeders;

use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Se obtiene los roles que existen
        $superAdminRole = Role::where('name', 'super_admin')->first();
        $adminRole      = Role::where('name', 'admin')->first();
        $clienteRole    = Role::where('name', 'cliente')->first();

        // Verificar que los roles existen
        if (!$superAdminRole || !$adminRole || !$clienteRole) {
            echo "Error: Uno o más roles no se encontraron. Asegúrate de ejecutar primero el RoleSeeder.\n";
            return;
        }

        // Usuario Super Admin - Dan
        $dan = User::create([
            'name'      => 'Dan',
            'last_name' => 'Muñoz',
            'email'     => 'dan@gmail.com',
            'password'  => Hash::make('password'),
        ]);
        $dan->roles()->attach($superAdminRole->id);

        // 5 admins detallados
        $admins = [
            ['name' => 'John',      'last_name' => 'Muñoz',    'email' => 'john@gmail.com'],
            ['name' => 'Alexandra', 'last_name' => 'Navarro',  'email' => 'alexandra@gmail.com'],
            ['name' => 'Nicolás',   'last_name' => 'Muñoz',    'email' => 'nicolas@gmail.com'],
            ['name' => 'Gabriel',   'last_name' => 'Chilito',  'email' => 'gabriel@gmail.com'],
            ['name' => 'Wilber',    'last_name' => 'Anacona',  'email' => 'wilber@gmail.com'],
        ];

        foreach ($admins as $admin) {
            $user = User::create([
                'name'      => $admin['name'],
                'last_name' => $admin['last_name'],
                'email'     => $admin['email'],
                'password'  => Hash::make('password'),
            ]);
            $user->roles()->attach($adminRole->id);
        }

        // Cliente específico
        $clienteEspecifico = User::create([
            'name'      => 'Cliente Específico',
            'last_name' => 'Apellido Específico',
            'email'     => 'cliente@gmail.com',
            'password'  => Hash::make('password'),
        ]);
        $clienteEspecifico->roles()->attach($clienteRole->id);

        // 49 clientes generados con Faker
        User::factory()->count(10)->create()->each(function ($user) use ($clienteRole) {
            $user->roles()->attach($clienteRole->id);
        });
    }
}
