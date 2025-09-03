@extends('layouts.master')

@section('title', 'Tambah Rak')

@section('content')
    <div class="container">
        <h4 class="mb-3">Tambah Rak</h4>

        <form action="{{ url('/rak') }}" method="POST">
            @csrf

            <div class="form-group">
                <label>ID Rak</label>
                <input type="text" name="id_rak" class="form-control" required>
            </div>

            <div class="form-group">
                <label>Nomor Rak</label>
                <input type="text" name="nmr_rak" class="form-control" required>
            </div>

            <div class="form-group">
                <label>Baris Rak</label>
                <input type="text" name="baris_rak" class="form-control" required>
            </div>

            <button class="btn btn-primary btn-sm">Simpan</button>
            <a href="{{ url('/rak') }}" class="btn btn-secondary btn-sm">Kembali</a>
        </form>
    </div>
@endsection