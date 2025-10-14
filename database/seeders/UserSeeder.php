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
            'name'      => 'Super',
            'last_name' => 'admin',
            'email'     => 'super@gmail.com',
            'password'  => Hash::make('password'),
        ]);
        $dan->roles()->attach($superAdminRole->id);

        // 5 admins detallados
        $admins = [
            ['name' => 'Dan',   'last_name' => 'Muñoz',    'email' => 'dan@gmail.com'],
            ['name' => 'Lina',      'last_name' => 'Bambague',    'email' => 'lina@gmail.com'],
            ['name' => 'Camilo', 'last_name' => 'Piñares',  'email' => 'camilo@gmail.com'],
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
