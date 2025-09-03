@extends('layouts.master')

@section('title', 'Tambah Kategori')

@section('content')
    <div class="container">
        <h4 class="mb-3">Tambah Kategori</h4>

        <form action="{{ url('/kategori') }}" method="POST">
            @csrf
            <div class="form-group">
                <label>ID Kategori</label>
                <input type="text" name="id_kategori" class="form-control" required>
            </div>
            <div class="form-group">
                <label>Jenis Buku</label>
                <input type="text" name="jenis_buku" class="form-control" required>
            </div>
            <button class="btn btn-primary btn-sm">Simpan</button>
            <a href="{{ url('/kategori') }}" class="btn btn-secondary btn-sm">Kembali</a>
        </form>
    </div>
@endsection