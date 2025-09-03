<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Siswa;

class SiswaSeeder extends Seeder
{
    public function run(): void
    {
        Siswa::create([
            'nisn' => '1234567890',
            'nm_siswa' => 'Ahmad Fauzi',
            'jenis_kelamin' => 'Laki-laki',
            'tempat_lahir' => 'Yogyakarta',
            'tgl_lahir' => '2012-06-15',
            'foto_siswa' => 'foto_siswa/default.jpg',
            'kelas' => '5A',
        ]);

        Siswa::create([
            'nisn' => '0987654321',
            'nm_siswa' => 'Siti Aminah',
            'jenis_kelamin' => 'Perempuan',
            'tempat_lahir' => 'Sleman',
            'tgl_lahir' => '2013-03-20',
            'foto_siswa' => 'foto_siswa/default.jpg',
            'kelas' => '4B',
        ]);
    }
}
