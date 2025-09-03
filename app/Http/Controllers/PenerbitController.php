<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Penerbit;

class PenerbitController extends Controller
{
    public function index()
    {
        $penerbit = Penerbit::all();
        return view('penerbit.index', compact('penerbit'));
    }

    public function create()
    {
        return view('penerbit.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'id_penerbit' => 'required|unique:penerbit,id_penerbit|max:10',
            'nm_penerbit' => 'required|max:30',
        ]);

        Penerbit::create($request->all());
        return redirect('/penerbit')->with('success', 'Data penerbit berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $penerbit = Penerbit::findOrFail($id);
        return view('penerbit.edit', compact('penerbit'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'nm_penerbit' => 'required|max:30',
        ]);

        $penerbit = Penerbit::findOrFail($id);
        $penerbit->update($request->only('nm_penerbit'));

        return redirect('/penerbit')->with('success', 'Data penerbit berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $penerbit = Penerbit::findOrFail($id);
        $penerbit->delete();

        return redirect('/penerbit')->with('success', 'Data penerbit berhasil dihapus.');
    }
}
