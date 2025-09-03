<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class UserSeeder extends Seeder
{
    /**
     * Jalankan seeder.
     */
    public function run(): void
    {
        User::create([
            'id' => 'ADM001',
            'username' => 'admin',
            'email' => 'admin@example.com',
            'password' => Hash::make('admin123'), // pastikan di-hash
            'nama' => 'Admin Perpus',
            'jenis_kelamin' => 'L',
            'no_hp' => '081234567890',
            'hak_akses' => 'admin',
            'jabatan' => 'Kepala Perpustakaan',
            'alamat' => 'Jl. Pendidikan No. 1',
            'foto' => 'logosd.jpg', // atau foto lain jika ada di public/img
        ]);

        User::create([
            'id' => 'PTG001',
            'username' => 'petugas1',
            'email' => 'petugas1@example.com',
            'password' => Hash::make('petugas123'),
            'nama' => 'Petugas Satu',
            'jenis_kelamin' => 'P',
            'no_hp' => '082345678901',
            'hak_akses' => 'petugas',
            'jabatan' => 'Wali Kelas',
            'alamat' => 'Jl. Perpustakaan No. 2',
            'foto' => 'default.png',
        ]);
    }
}
