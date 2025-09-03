<?php

namespace App\Http\Controllers;

use App\Models\Buku;
use App\Models\Peminjaman;
use App\Models\Siswa;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Carbon\Carbon;

class PeminjamanController extends Controller
{
    public function index()
    {
        $siswa = Siswa::paginate(5); // ✅ gunakan paginate agar bisa digunakan di blade
        $buku = Buku::all();
        $peminjaman = Peminjaman::with(['siswa', 'buku'])
            ->orderByDesc('created_at')
            ->paginate(10);

        return view('peminjaman.index', compact('siswa', 'buku', 'peminjaman'));
    }

    public function create(Request $request)
{
    $search = $request->query('search');

    $siswa = Siswa::when($search, function ($query, $search) {
            return $query->where('nm_siswa', 'like', "%{$search}%")
                         ->orWhere('nisn', 'like', "%{$search}%");
        })
        ->orderBy('nm_siswa')
        ->paginate(5)
        ->withQueryString(); // agar pagination tetap membawa query pencarian

    $buku = Buku::where('jumlah', '>', 0)->get(); // hanya buku yang tersedia

    return view('peminjaman.create', compact('siswa', 'buku'));
}


    public function store(Request $request)
    {
        $request->validate([
            'tgl_pinjam' => 'required|date',
            'tgl_kembali' => 'required|date|after_or_equal:tgl_pinjam',
            'id_buku' => 'required|exists:buku,id_buku',
            'nisn' => 'required|exists:siswa,nisn',
        ]);

        $buku = Buku::findOrFail($request->id_buku);
        if ($buku->jumlah <= 0) {
            return back()->with('error', 'Stok buku habis.');
        }

        $kode = 'PMJ' . strtoupper(Str::random(5));
        Peminjaman::create([
            'kd_peminjaman' => $kode,
            'tgl_pinjam' => $request->tgl_pinjam,
            'tgl_kembali' => $request->tgl_kembali,
            'status' => 'Dipinjam',
            'id_buku' => $buku->id_buku,
            'nisn' => $request->nisn,
            'user_id' => auth()->id(),
            'perpanjangan_count' => 0,
        ]);

        // kurangi jumlah stok buku
        $buku->decrement('jumlah');

        return redirect()->route('peminjaman.index')->with('success', 'Peminjaman berhasil ditambahkan.');
    }

    public function destroy($id)
    {
        $peminjaman = Peminjaman::findOrFail($id);

        // Tambahkan kembali stok buku jika status masih Dipinjam
        if ($peminjaman->status === 'Dipinjam') {
            $buku = Buku::find($peminjaman->id_buku);
            $buku?->increment('jumlah');
        }

        $peminjaman->delete();

        return redirect()->route('peminjaman.index')->with('success', 'Peminjaman berhasil dihapus.');
    }

    public function perpanjang($kd)
    {
        $peminjaman = Peminjaman::where('kd_peminjaman', $kd)->firstOrFail();

        if ($peminjaman->perpanjangan_count >= 1) {
            return back()->with('error', 'Sudah diperpanjang 1 kali.');
        }

        // Tambah 7 hari ke tanggal kembali
        $peminjaman->tgl_kembali = Carbon::parse($peminjaman->tgl_kembali)->addDays(7);
        $peminjaman->perpanjangan_count += 1;
        $peminjaman->save();

        return back()->with('success', 'Peminjaman diperpanjang 7 hari.');
    }

    public function selectSiswa($nisn)
    {
        $siswa = Siswa::where('nisn', $nisn)->firstOrFail();

        session(['selected_siswa' => [
            'nisn' => $siswa->nisn,
            'nm_siswa' => $siswa->nm_siswa,
        ]]);

        return redirect()->route('peminjaman.create')->with('success', 'Siswa berhasil dipilih.');
    }

    public function show($id)
    {
        $peminjaman = Peminjaman::with(['siswa', 'buku', 'user'])->findOrFail($id);
        return view('peminjaman.show', compact('peminjaman'));
    }
}
