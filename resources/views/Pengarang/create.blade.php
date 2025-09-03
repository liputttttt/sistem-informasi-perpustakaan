@extends('layouts.master')

@section('title', 'Tambah Pengarang')

@section('content')
    <div class="container">
        <h4 class="mb-3">Tambah Pengarang</h4>

        <form action="{{ url('/pengarang') }}" method="POST">
            @csrf
            <div class="form-group">
                <label>ID Pengarang</label>
                <input type="text" name="id_pengarang" class="form-control" required>
            </div>
            <div class="form-group">
                <label>Nama Pengarang</label>
                <input type="text" name="nm_pengarang" class="form-control" required>
            </div>
            <button class="btn btn-primary btn-sm">Simpan</button>
            <a href="{{ url('/pengarang') }}" class="btn btn-secondary btn-sm">Kembali</a>
        </form>
    </div>
@endsection