<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pengarang;

class PengarangController extends Controller
{
    public function index()
    {
        $pengarang = Pengarang::all();
        return view('pengarang.index', compact('pengarang'));
    }

    public function create()
    {
        return view('pengarang.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'id_pengarang' => 'required|unique:pengarang,id_pengarang|max:10',
            'nm_pengarang' => 'required|max:30',
        ]);

        Pengarang::create($request->all());

        return redirect('/pengarang')->with('success', 'Data pengarang berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $pengarang = Pengarang::findOrFail($id);
        return view('pengarang.edit', compact('pengarang'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'nm_pengarang' => 'required|max:30',
        ]);

        $pengarang = Pengarang::findOrFail($id);
        $pengarang->update($request->only('nm_pengarang'));

        return redirect('/pengarang')->with('success', 'Data pengarang berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $pengarang = Pengarang::findOrFail($id);
        $pengarang->delete();

        return redirect('/pengarang')->with('success', 'Data pengarang berhasil dihapus.');
    }
}
