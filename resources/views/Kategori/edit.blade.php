@extends('layouts.master')

@section('title', 'Edit Kategori')

@section('content')
    <div class="container">
        <h4 class="mb-3">Edit Kategori</h4>

        <form action="{{ url('/kategori' . $kategori->id_kategori) }}" method="POST">
            @csrf @method('PUT')
            <div class="form-group">
                <label>ID Kategori</label>
                <input type="text" class="form-control" value="{{ $kategori->id_kategori }}" disabled>
            </div>
            <div class="form-group">
                <label>Jenis Buku</label>
                <input type="text" name="jenis_buku" class="form-control" value="{{ $kategori->jenis_buku }}" required>
            </div>
            <button class="btn btn-primary btn-sm">Update</button>
            <a href="{{ url('/kategori') }}" class="btn btn-secondary btn-sm">Kembali</a>
        </form>
    </div>
@endsection