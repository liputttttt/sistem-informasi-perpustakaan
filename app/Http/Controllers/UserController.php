<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\File;

class UserController extends Controller
{
    public function index()
    {
        $petugas = User::whereIn('hak_akses', ['petugas', 'admin'])->get();
        return view('petugas.index', compact('petugas'));
    }

    public function create()
    {
        return view('petugas.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'username' => 'required|unique:users',
            'nama' => 'required',
            'email' => 'required|email|unique:users',
            'password' => 'required|min:6',
            'jenis_kelamin' => 'required|in:Laki-laki,Perempuan',
            'no_hp' => 'required',
            'jabatan' => 'required',
            'alamat' => 'required',
            'hak_akses' => 'required|in:admin,petugas',
            'foto' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $foto = 'default.png';
        if ($request->hasFile('foto')) {
            $file = $request->file('foto');
            $foto = uniqid() . '_' . $file->getClientOriginalName();
            $file->move(public_path('foto_petugas'), $foto);
        }

        User::create([
            'id' => 'PTG' . rand(100, 999),
            'username' => $request->username,
            'nama' => $request->nama,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'jenis_kelamin' => $request->jenis_kelamin,
            'no_hp' => $request->no_hp,
            'jabatan' => $request->jabatan,
            'alamat' => $request->alamat,
            'foto' => $foto,
            'hak_akses' => $request->hak_akses,
        ]);

        return redirect()->route('petugas.index')->with('success', 'Petugas/Admin berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $petugas = User::findOrFail($id);
        return view('petugas.edit', compact('petugas'));
    }

    public function update(Request $request, $id)
    {
        $petugas = User::findOrFail($id);

        $request->validate([
            'username' => 'required|unique:users,username,' . $id,
            'nama' => 'required',
            'email' => 'required|email|unique:users,email,' . $id,
            'password' => 'nullable|min:6',
            'jenis_kelamin' => 'required|in:L,P',
            'no_hp' => 'required',
            'jabatan' => 'required',
            'alamat' => 'required',
            'hak_akses' => 'required|in:admin,petugas',
            'foto' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        if ($request->hasFile('foto')) {
            if ($petugas->foto && $petugas->foto !== 'default.png') {
                $oldPath = public_path('foto_petugas/' . $petugas->foto);
                if (File::exists($oldPath)) {
                    File::delete($oldPath);
                }
            }

            $file = $request->file('foto');
            $fotoBaru = uniqid() . '_' . $file->getClientOriginalName();
            $file->move(public_path('foto_petugas'), $fotoBaru);
            $petugas->foto = $fotoBaru;
        }

        $petugas->username = $request->username;
        $petugas->nama = $request->nama;
        $petugas->email = $request->email;
        $petugas->jenis_kelamin = $request->jenis_kelamin;
        $petugas->no_hp = $request->no_hp;
        $petugas->jabatan = $request->jabatan;
        $petugas->alamat = $request->alamat;
        $petugas->hak_akses = $request->hak_akses;

        if ($request->filled('password')) {
            $petugas->password = Hash::make($request->password);
        }

        $petugas->save();

        return redirect()->route('petugas.index')->with('success', 'Data berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $petugas = User::findOrFail($id);

        if ($petugas->foto && $petugas->foto !== 'default.png') {
            $fotoPath = public_path('foto_petugas/' . $petugas->foto);
            if (File::exists($fotoPath)) {
                File::delete($fotoPath);
            }
        }

        $petugas->delete();

        return redirect()->route('petugas.index')->with('success', 'Data berhasil dihapus.');
    }
}
