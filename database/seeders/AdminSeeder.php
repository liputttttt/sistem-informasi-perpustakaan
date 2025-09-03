<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'id' => 'ADM001',
            'name' => 'Admin Perpustakaan',
            'email' => 'admin@example.com',
            'password' => Hash::make('admin123'), // otomatis dibcrypt
            'role' => 'admin', // jika ada kolom role
        ]);
    }
    
}
