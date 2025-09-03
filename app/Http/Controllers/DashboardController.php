<?php

namespace App\Http\Controllers;

use App\Models\Siswa;
use App\Models\Buku;
use App\Models\Peminjaman;
use App\Models\Pengembalian;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function dashboard()
    {
        $jumlahSiswa = Siswa::count();
        $jumlahBuku = Buku::count();
        $jumlahPeminjaman = Peminjaman::count();
        $jumlahPengembalian = Pengembalian::count();
        $jumlahPengembalian = Pengembalian::count();

        // Jumlah pengembalian terlambat
        $jumlahTerlambat = Pengembalian::where('status_pengembalian', 'Terlambat')->count();

        return view('Dashboard.dashboard', compact(
            'jumlahSiswa',
            'jumlahBuku',
            'jumlahPeminjaman',
            'jumlahPengembalian',
            'jumlahPengembalian',
            'jumlahTerlambat',
        ));
        

        
    }

    public function petugas()
    {
        $user = Auth::user();
        return view('dashboard.petugas', compact('user'));
    }
}
