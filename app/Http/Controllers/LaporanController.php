<?php

namespace App\Http\Controllers;

use App\Models\Buku;
use App\Models\Peminjaman;
use App\Models\Pengembalian;
use Illuminate\Http\Request;

class LaporanController extends Controller
{
    // Laporan Buku dengan filter bulan dan tahun
    public function laporanBuku(Request $request)
{
    $query = Buku::with(['pengarang', 'penerbit']);

    if ($request->filled('bulan')) {
        $query->whereMonth('created_at', $request->bulan);
    }

    if ($request->filled('tahun')) {
        $query->whereYear('created_at', $request->tahun);
    }

    $buku = $query->get();

    // Ambil daftar tahun dari created_at untuk dropdown tahun
    $tahunList = Buku::selectRaw('YEAR(created_at) as tahun')
        ->distinct()
        ->orderBy('tahun', 'desc')
        ->pluck('tahun');

    return view('laporan.buku', compact('buku', 'tahunList'));
}


    // Laporan Peminjaman
     public function laporanPeminjaman(Request $request)
    {
        $bulan = $request->bulan;
        $tahun = $request->tahun;

        $query = Peminjaman::with(['siswa', 'buku', 'user']);

        if ($bulan && $tahun) {
            $query->whereMonth('tgl_pinjam', $bulan)
                  ->whereYear('tgl_pinjam', $tahun);
        } elseif ($tahun) {
            $query->whereYear('tgl_pinjam', $tahun);
        }

        $data = $query->get();

        // Ambil daftar tahun dari data peminjaman
        $tahunList = Peminjaman::selectRaw('YEAR(tgl_pinjam) as tahun')
                         ->distinct()
                         ->orderBy('tahun', 'desc')
                         ->pluck('tahun');

        return view('laporan.peminjaman', compact('data', 'tahunList'));
    }
    // Laporan Pengembalian
    public function laporanPengembalian(Request $request)
{
    $bulan = $request->bulan;
    $tahun = $request->tahun;

    $query = Pengembalian::with([
        'peminjaman.buku',
        'peminjaman.siswa',
        'user'
    ]);

    // Filter berdasarkan bulan dan tahun jika dipilih
    if ($bulan && $tahun) {
        $query->whereMonth('tgl_pengembalian', $bulan)
              ->whereYear('tgl_pengembalian', $tahun);
    } elseif ($bulan) {
        $query->whereMonth('tgl_pengembalian', $bulan);
    } elseif ($tahun) {
        $query->whereYear('tgl_pengembalian', $tahun);
    }

    $data = $query->orderBy('tgl_pengembalian', 'desc')->get();

    // Ambil daftar tahun dari data pengembalian
    $tahunList = Pengembalian::selectRaw('YEAR(tgl_pengembalian) as tahun')
                    ->distinct()
                    ->orderBy('tahun', 'desc')
                    ->pluck('tahun');

    return view('laporan.pengembalian', compact('data', 'tahunList'));
}
}
