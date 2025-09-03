@extends('layouts.master')

@section('title', 'Tambah Penerbit')

@section('content')
    <div class="container">
        <h4 class="mb-3">Tambah Penerbit</h4>

        <form action="{{ url('/penerbit') }}" method="POST">
            @csrf
            <div class="form-group">
                <label>ID Penerbit</label>
                <input type="text" name="id_penerbit" class="form-control" required>
            </div>
            <div class="form-group">
                <label>Nama Penerbit</label>
                <input type="text" name="nm_penerbit" class="form-control" required>
            </div>
            <button class="btn btn-primary btn-sm">Simpan</button>
            <a href="{{ url('/penerbit') }}" class="btn btn-secondary btn-sm">Kembali</a>
        </form>
    </div>
@endsection