<?php

namespace App\Http\Controllers;

use App\Models\Rak;
use Illuminate\Http\Request;

class RakController extends Controller
{
    public function index()
    {
        $rak = Rak::all();
        return view('rak.index', compact('rak'));
    }

    public function create()
    {
        return view('rak.create');
    }

    public function store(Request $request)
{
    $request->validate([
        'id_rak' => 'required|unique:rak,id_rak|max:5',
        'nmr_rak' => 'required|max:5',
        'baris_rak' => 'required|max:4',
    ]);

    Rak::create($request->all());

    return redirect('/rak')->with('success', 'Rak berhasil ditambahkan.');
}


    public function edit($id)
    {
        $rak = Rak::findOrFail($id);
        return view('rak.edit', compact('rak'));
    }

   public function update(Request $request, $id)
{
    $request->validate([
        'nmr_rak' => 'required|max:5',
        'baris_rak' => 'required|max:4',
    ]);

    $rak = Rak::findOrFail($id);
    
    // Update hanya field yang diizinkan (kecuali id_rak)
    $rak->update($request->only(['nmr_rak', 'baris_rak']));

    return redirect('/rak')->with('success', 'Rak berhasil diperbarui.');
}


    public function destroy($id)
    {
        $rak = Rak::findOrFail($id);
        $rak->delete();
        return redirect('/rak')->with('success', 'Rak berhasil dihapus.');
    }
}
