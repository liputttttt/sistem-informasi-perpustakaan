@extends('layouts.master')

@section('title', 'Edit Pengarang')

@section('content')
    <div class="container">
        <h4 class="mb-3">Edit Pengarang</h4>

        <form action="{{ url('/pengarang' . $pengarang->id_pengarang) }}" method="POST">
            @csrf @method('PUT')
            <div class="form-group">
                <label>ID Pengarang</label>
                <input type="text" class="form-control" value="{{ $pengarang->id_pengarang }}" disabled>
            </div>
            <div class="form-group">
                <label>Nama Pengarang</label>
                <input type="text" name="nm_pengarang" class="form-control" value="{{ $pengarang->nm_pengarang }}" required>
            </div>
            <button class="btn btn-primary btn-sm">Update</button>
            <a href="{{ url('/pengarang') }}" class="btn btn-secondary btn-sm">Kembali</a>
        </form>
    </div>
@endsection