<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use RuntimeException;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        $password = env('SEED_ADMIN_PASSWORD');

        if (! is_string($password) || $password === '') {
            throw new RuntimeException(
                'Define SEED_ADMIN_PASSWORD en el archivo .env antes de ejecutar el seeder.'
            );
        }

        User::updateOrCreate(
            ['document' => '100000000'],
            [
                'name' => 'Administrador',
                'last_name' => 'Inicial',
                'document_type' => 'cc',
                'role' => 'administrator',
                'status' => 'active',
                'address' => 'Configuración local',
                'age' => 30,
                'phone' => '3000000000',
                'email' => 'admin@schoolruter.local',
                'password' => Hash::make($password),
            ]
        );
    }
}