<?php

namespace App\Http\Controllers;

use App\Models\Pengembalian;
use App\Models\Peminjaman;
use Illuminate\Http\Request;
use Carbon\Carbon;

class PengembalianController extends Controller
{
    public function index()
    {
        $pengembalian = Pengembalian::with(['peminjaman.siswa', 'peminjaman.buku'])
            ->latest()
            ->paginate(10);

        return view('pengembalian.index', compact('pengembalian'));
    }

    public function create(Request $request)
    {
        $peminjaman = Peminjaman::with(['siswa', 'buku'])
            ->where('status', 'Dipinjam')
            ->get();

        // Jika dari tombol "Kembalikan" bawa kode peminjaman
        $selected = null;
        if ($request->has('kd_peminjaman')) {
            $selected = Peminjaman::with(['siswa', 'buku'])
                ->where('kd_peminjaman', $request->kd_peminjaman)
                ->first();
        }

        return view('pengembalian.create', compact('peminjaman', 'selected'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'kd_peminjaman' => 'required|exists:peminjaman,kd_peminjaman',
            'tgl_pengembalian' => 'required|date',
        ]);

        $peminjaman = Peminjaman::with('buku')->where('kd_peminjaman', $request->kd_peminjaman)->firstOrFail();

        $tgl_kembali = Carbon::parse($peminjaman->tgl_kembali);
        $tgl_pengembalian = Carbon::parse($request->tgl_pengembalian);

        // Hitung denda dan status
        $denda = 0;
        $status = 'Tepat Waktu';

        if ($tgl_pengembalian->gt($tgl_kembali)) {
            $selisih = $tgl_pengembalian->diffInDays($tgl_kembali);
            $denda = $selisih * 100;
            $status = 'Terlambat';
        }

        // Generate kode pengembalian yang aman
        $last = Pengembalian::orderBy('kd_pengembalian', 'desc')->first();
        if ($last) {
            $lastNumber = (int) substr($last->kd_pengembalian, 3);
            $nextNumber = $lastNumber + 1;
        } else {
            $nextNumber = 1;
        }
        $kode = 'KEM' . str_pad($nextNumber, 3, '0', STR_PAD_LEFT);

        Pengembalian::create([
            'kd_pengembalian' => $kode,
            'tgl_pengembalian' => $tgl_pengembalian->toDateString(),
            'kd_peminjaman' => $peminjaman->kd_peminjaman,
            'user_id' => auth()->id(),
            'denda' => $denda,
            'status_pengembalian' => $status,
        ]);

        // Update status peminjaman & kembalikan stok
        $peminjaman->update(['status' => 'Selesai']);
        $peminjaman->buku->increment('jumlah');

        return redirect()->route('pengembalian.index')->with('success', 'Pengembalian berhasil disimpan.');
    }

    public function destroy($kd_pengembalian)
    {
        $pengembalian = Pengembalian::where('kd_pengembalian', $kd_pengembalian)->firstOrFail();

        // Rollback status peminjaman dan stok
        $peminjaman = $pengembalian->peminjaman;
        $peminjaman->update(['status' => 'Dipinjam']);
        $peminjaman->buku->decrement('jumlah');

        $pengembalian->delete();

        return redirect()->route('pengembalian.index')->with('success', 'Data pengembalian berhasil dihapus.');
    }
}
