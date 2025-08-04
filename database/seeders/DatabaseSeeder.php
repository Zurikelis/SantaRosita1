<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Crear roles
        $roleAdmin    = Role::create(['name' => 'Admin', 'guard_name' => 'web']);
        $roleRH       = Role::create(['name' => 'RH', 'guard_name' => 'web']);
        $roleDoctor   = Role::create(['name' => 'Doctor', 'guard_name' => 'web']);
        $rolePaciente = Role::create(['name' => 'Paciente', 'guard_name' => 'web']);

        // Crear permisos
        $permisos = [
            'crear paciente',
            'crear doctor',
            'crear cita',
            'ver citas',
            'realizar consulta',
            'ver lista de pacientes',
            'ver historial clínico',
            'ver stock de medicinas',
            'ver doctores atendidos',
            'ver enfermedades',
            'ver medicamentos recetados',
            'ver roles',
            'administrar permisos',
            'crear usuario',
            'ver reportes'
        ];

        foreach ($permisos as $permiso) {
            Permission::create(['name' => $permiso, 'guard_name' => 'web']);
        }

        // Crear usuarios de ejemplo
        $adminUser = User::create([
            'name' => 'admin',
            'email' => 'admin@gmail.com',
            'password' => bcrypt('12345'),
            'email_verified_at' => now()
        ]);



        $rhUser = User::create([
            'name' => 'rh',
            'email' => 'rh@gmail.com',
            'password' => bcrypt('12345'),
            'email_verified_at' => now()
        ]);

        $doctorUser = User::create([
            'name' => 'doctor',
            'email' => 'doctor@gmail.com', 
            'password' => bcrypt('12345'),
            'email_verified_at' => now()
        ]);

        $pacienteUser = User::create([
            'name' => 'paciente',
            'email' => 'paciente@gmail.com',
            'password' => bcrypt('12345'),
            'email_verified_at' => now()
        ]);

        // Asignar roles
        $adminUser->assignRole($roleAdmin);
        $rhUser->assignRole($roleRH);
        $doctorUser->assignRole($roleDoctor);
        $pacienteUser->assignRole($rolePaciente);

        // Asignar permisos a roles
        $roleAdmin->syncPermissions(Permission::all()); // Todos los permisos

        $roleRH->syncPermissions([
            'crear cita',
            'crear usuario', 
        ]);

        $roleDoctor->syncPermissions([
            'ver citas',
            'realizar consulta',
            'ver lista de pacientes',
            'ver historial clínico',
            'ver stock de medicinas',
        ]);

        $rolePaciente->syncPermissions([
            'ver doctores atendidos',
            'ver historial clínico',
            'ver medicamentos recetados',
        ]);
    }
}

