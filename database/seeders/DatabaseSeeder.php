<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\TestType;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Create Super Admin
        User::create([
            'name' => 'Super Admin',
            'email' => 'superadmin@gmail.com',
            'password' => Hash::make('password'),
            'role' => 'superadmin',
        ]);

        // Create Admin
        User::create([
            'name' => 'Admin User',
            'email' => 'admin@gmail.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
        ]);

        // Create Peserta
        User::create([
            'name' => 'Peserta Test',
            'email' => 'peserta@gmail.com',
            'password' => Hash::make('password'),
            'role' => 'peserta',
        ]);

        // Create more peserta for testing
        for ($i = 1; $i <= 5; $i++) {
            User::create([
                'name' => "Peserta $i",
                'email' => "peserta$i@gmail.com",
                'password' => Hash::make('password'),
                'role' => 'peserta',
            ]);
        }

        // Create Test Types
        TestType::create([
            'name' => 'CFIT (Culture Fair Intelligence Test)',
            'slug' => 'cfit',
            'type' => 'multiple_choice',
            'description' => 'Tes kecerdasan yang mengukur kemampuan kognitif tanpa pengaruh budaya',
        ]);

        TestType::create([
            'name' => 'Kraepelin',
            'slug' => 'kraepelin',
            'type' => 'arithmetic',
            'description' => 'Tes aritmatika untuk mengukur kecepatan, ketelitian, dan konsistensi kerja',
        ]);

        TestType::create([
            'name' => 'Wartegg',
            'slug' => 'wartegg',
            'type' => 'drawing',
            'description' => 'Tes proyektif dengan melengkapi gambar dari 8 kotak stimulus',
        ]);

        TestType::create([
            'name' => 'Tes Menggambar Pohon',
            'slug' => 'pohon',
            'type' => 'drawing',
            'description' => 'Tes proyektif kepribadian dengan menggambar pohon',
        ]);

        TestType::create([
            'name' => 'Tes Menggambar Orang (DAP)',
            'slug' => 'orang',
            'type' => 'drawing',
            'description' => 'Draw A Person test untuk mengukur aspek kepribadian',
        ]);
    }
}
