<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Siswa;

class SiswaController extends Controller
{
    // Menampilkan daftar siswa
    public function index(Request $request)
    {
        $search = $request->input('search');

        $siswa = Siswa::query()
            ->when($search, function ($query, $search) {
                return $query->where('nm_siswa', 'like', "%{$search}%")
                             ->orWhere('nisn', 'like', "%{$search}%");
            })
            ->orderBy('nm_siswa')
            ->paginate(10);

        return view('siswa.index', compact('siswa'));
    }

    // Form tambah
    public function create()
    {
        return view('siswa.create');
    }

    // Simpan siswa baru
    public function store(Request $request)
    {
        $request->validate([
            'nisn'           => 'required|unique:siswa,nisn|max:10',
            'nama'           => 'required|max:40',
            'jenis_kelamin'  => 'required|in:Laki-laki,Perempuan',
            'tempat_lahir'   => 'required|max:30',
            'tanggal_lahir'  => 'required|date',
            'kelas'          => 'required|max:10',
            'foto'           => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $nama_file = null;

        if ($request->hasFile('foto')) {
            $file = $request->file('foto');
            $nama_file = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('uploads/foto_siswa'), $nama_file);
        }

        Siswa::create([
            'nisn'          => $request->nisn,
            'nm_siswa'      => $request->nama,
            'jenis_kelamin' => $request->jenis_kelamin,
            'tempat_lahir'  => $request->tempat_lahir,
            'tgl_lahir'     => $request->tanggal_lahir,
            'kelas'         => $request->kelas,
            'foto_siswa'    => $nama_file,
        ]);

        return redirect()->route('siswa.index')->with('success', 'Siswa berhasil ditambahkan');
    }

    // Form edit
    public function edit($nisn)
    {
        $siswa = Siswa::findOrFail($nisn);
        return view('siswa.edit', compact('siswa'));
    }

    // Simpan update siswa
    public function update(Request $request, $nisn)
    {
        $siswa = Siswa::findOrFail($nisn);

        $request->validate([
            'nama'           => 'required|max:40',
            'jenis_kelamin'  => 'required|in:Laki-laki,Perempuan',
            'tempat_lahir'   => 'required|max:30',
            'tanggal_lahir'  => 'required|date',
            'kelas'          => 'required|max:10',
            'foto'           => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $nama_file = $siswa->foto_siswa;

        if ($request->hasFile('foto')) {
            // Hapus foto lama
            $oldPath = public_path('uploads/foto_siswa/' . $siswa->foto_siswa);
            if ($siswa->foto_siswa && file_exists($oldPath)) {
                unlink($oldPath);
            }

            // Upload foto baru
            $file = $request->file('foto');
            $nama_file = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('uploads/foto_siswa'), $nama_file);
        }

        $siswa->update([
            'nm_siswa'      => $request->nama,
            'jenis_kelamin' => $request->jenis_kelamin,
            'tempat_lahir'  => $request->tempat_lahir,
            'tgl_lahir'     => $request->tanggal_lahir,
            'kelas'         => $request->kelas,
            'foto_siswa'    => $nama_file,
        ]);

        return redirect()->route('siswa.index')->with('success', 'Data siswa berhasil diperbarui.');
    }

    // Cetak detail siswa
    public function cetak($nisn)
    {
        $siswa = Siswa::find($nisn);
        if (!$siswa) {
            return redirect()->route('siswa.index')->with('error', 'Siswa tidak ditemukan');
        }

        return view('siswa.print', ['detail' => $siswa]);
    }

    // Hapus siswa
    public function destroy($nisn)
    {
        $siswa = Siswa::findOrFail($nisn);

        // Hapus foto dari folder lokal
        $path = public_path('uploads/foto_siswa/' . $siswa->foto_siswa);
        if ($siswa->foto_siswa && file_exists($path)) {
            unlink($path);
        }

        $siswa->delete();

        return redirect()->route('siswa.index')->with('success', 'Siswa berhasil dihapus');
    }
}
