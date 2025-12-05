<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run()
    {
        // Create Admin
        User::create([
            'name' => 'Admin',
            'email' => 'admin@lms.ac.id',
            'password' => Hash::make('admin1234'),
            'role' => 'admin',
            'nim_nip' => 'ADM001'
        ]);

        // Create Dosen
        User::create([
            'name' => 'Dr. John Doe',
            'email' => 'dosen@lms.ac.id',
            'password' => Hash::make('password'),
            'role' => 'dosen',
            'nim_nip' => '198501012010011001'
        ]);


        // Create Students
        User::create([
            'name' => 'Alfin kaligis',
            'email' => 'alfin@lms.ac.id',
            'password' => Hash::make('12345678'),
            'role' => 'mahasiswa',
            'nim_nip' => '23210096'
        ]);

    }
}
