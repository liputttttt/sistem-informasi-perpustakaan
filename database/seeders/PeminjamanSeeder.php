<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class PeminjamanSeeder extends Seeder
{
    /**
     * Jalankan seeder.
     */
    public function run(): void
    {
        DB::table('peminjaman')->insert([
            [
                'kd_peminjaman' => 'PIN001',
                'user_id' => 'PT001',
                'tgl_pinjam' => Carbon::now()->subDays(5)->format('Y-m-d'),
                'tgl_kembali' => Carbon::now()->addDays(2)->format('Y-m-d'),
                'status' => 'Dipinjam',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'kd_peminjaman' => 'PIN002',
                'user_id' => 'PT002',
                'tgl_pinjam' => Carbon::now()->subDays(10)->format('Y-m-d'),
                'tgl_kembali' => Carbon::now()->subDays(2)->format('Y-m-d'),
                'status' => 'Dikembalikan',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'kd_peminjaman' => 'PIN003',
                'user_id' => 'PT003',
                'tgl_pinjam' => Carbon::now()->subDays(15)->format('Y-m-d'),
                'tgl_kembali' => Carbon::now()->subDays(5)->format('Y-m-d'),
                'status' => 'Hilang',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
