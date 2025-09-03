<?php

namespace App\Http\Controllers;

use App\Models\Buku;
use App\Models\Kategori;
use App\Models\Pengarang;
use App\Models\Penerbit;
use App\Models\Rak;
use Illuminate\Http\Request;

class BukuController extends Controller
{
   public function index(Request $request)
{
    $query = Buku::with(['pengarang', 'penerbit', 'kategori', 'rak']);

    if ($request->filled('search')) {
        $search = $request->search;
        $query->where(function($q) use ($search) {
            $q->where('judul_buku', 'like', "%{$search}%")
              ->orWhere('id_buku', 'like', "%{$search}%")
              ->orWhereHas('pengarang', function($q2) use ($search) {
                  $q2->where('nm_pengarang', 'like', "%{$search}%");
              })
              ->orWhereHas('penerbit', function($q2) use ($search) {
                  $q2->where('nm_penerbit', 'like', "%{$search}%");
              });
        });
    }

    if ($request->filled('filter_kategori')) {
        $query->where('id_kategori', $request->filter_kategori);
    }

    if ($request->filled('filter_rak')) {
        $query->where('id_rak', $request->filter_rak);
    }

    $buku = $query->latest()->get();

    $kategoriList = Kategori::pluck('jenis_buku', 'id_kategori');
    $rakList = Rak::pluck('nmr_rak', 'id_rak');

    return view('buku.index', compact('buku', 'kategoriList', 'rakList'));
}


    public function create()
    {
        $kategoriList = Kategori::pluck('jenis_buku', 'id_kategori');
        $pengarangList = Pengarang::orderBy('nm_pengarang')->pluck('nm_pengarang', 'id_pengarang');
        $penerbitList = Penerbit::orderBy('nm_penerbit')->pluck('nm_penerbit', 'id_penerbit');
        $rakList = Rak::orderBy('nmr_rak')->pluck('nmr_rak', 'id_rak');

        return view('buku.create', compact('kategoriList', 'pengarangList', 'penerbitList', 'rakList'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'id_buku' => 'required|unique:buku,id_buku',
            'judul_buku' => 'required',
            'id_pengarang' => 'required',
            'id_penerbit' => 'required',
            'thn_terbit' => 'required|numeric|min:1900|max:' . date('Y'),
            'bahasa' => 'required',
            'jumlah' => 'required|numeric|min:1',
            'id_kategori' => 'required',
            'id_rak' => 'required',
        ]);

        Buku::create($request->all());

        return redirect()->route('buku.index')->with('success', 'Buku berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $buku = Buku::findOrFail($id);

        $kategoriList = Kategori::pluck('jenis_buku', 'id_kategori');
        $pengarangList = Pengarang::orderBy('nm_pengarang')->pluck('nm_pengarang', 'id_pengarang');
        $penerbitList = Penerbit::orderBy('nm_penerbit')->pluck('nm_penerbit', 'id_penerbit');
        $rakList = Rak::orderBy('nmr_rak')->pluck('nmr_rak', 'id_rak');

        return view('buku.edit', compact('buku', 'kategoriList', 'pengarangList', 'penerbitList', 'rakList'));
    }

    public function update(Request $request, $id)
    {
        $buku = Buku::findOrFail($id);

        $request->validate([
            'id_buku' => 'required|unique:buku,id_buku,' . $buku->id_buku . ',id_buku',
            'judul_buku' => 'required',
            'id_pengarang' => 'required',
            'id_penerbit' => 'required',
            'thn_terbit' => 'required|numeric|min:1900|max:' . date('Y'),
            'bahasa' => 'required',
            'jumlah' => 'required|numeric|min:1',
            'id_kategori' => 'required',
            'id_rak' => 'required',
        ]);

        $buku->update($request->all());

        return redirect()->route('buku.index')->with('success', 'Data buku berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $buku = Buku::findOrFail($id);
        $buku->delete();

        return redirect()->route('buku.index')->with('success', 'Buku berhasil dihapus.');
    }
}
