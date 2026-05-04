<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. Crear un usuario Administrador específico
        \App\Models\User::factory()->create([
            'name' => 'Administrador',
            'email' => 'admin@example.com',
            'password' => bcrypt('admin123'), // O Hash::make('admin123')
            'role' => 'admin',
        ]);

        // 2. Crear usuarios estándar de prueba (opcional)
        \App\Models\User::factory(5)->create([
            'role' => 'user'
        ]);

        // \App\Models\User::factory()->create([
        //     'name' => 'Test User',
        //     'email' => 'test@example.com',
        // ]);

        // \App\Models\Category::factory(5)->create();
        // \App\Models\JobType::factory(5)->create();

        // \App\Models\Job::factory(25)->create();
    }
}
