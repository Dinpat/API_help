<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User; 
use Illuminate\Support\Facades\Hash; 

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        
        User::create([
            'name' => 'Admin IT',
            'email' => 'admin@it.com',
            'role' => 'it', // 
            'password' => Hash::make('password'), 
        ]);

        
        User::create([
            'name' => 'Budi Karyawan',
            'email' => 'budi@karyawan.com',
            'role' => 'karyawan', 
            'password' => Hash::make('password'), 
        ]);
    }
}