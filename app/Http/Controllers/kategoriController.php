<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Kategori;

class KategoriController extends Controller
{
    public function index()
    {
        $kategori = Kategori::all();
        return view('kategori.index', compact('kategori'));
    }

    public function create()
    {
        return view('kategori.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'id_kategori' => 'required|unique:kategori,id_kategori|max:10',
            'jenis_buku' => 'required|max:255',
        ]);

        Kategori::create($request->all());

        return redirect('/kategori')->with('success', 'Data kategori berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $kategori = Kategori::findOrFail($id);
        return view('kategori.edit', compact('kategori'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'jenis_buku' => 'required|max:255',
        ]);

        $kategori = Kategori::findOrFail($id);
        $kategori->update($request->only('jenis_buku'));

        return redirect('/kategori')->with('success', 'Data kategori berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $kategori = Kategori::findOrFail($id);
        $kategori->delete();

        return redirect('/kategori')->with('success', 'Data kategori berhasil dihapus.');
    }
}
