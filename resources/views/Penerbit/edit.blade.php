@extends('layouts.master')

@section('title', 'Edit Penerbit')

@section('content')
    <div class="container">
        <h4 class="mb-3">Edit Penerbit</h4>

        <form action="{{ url('/penerbit' . $penerbit->id_penerbit) }}" method="POST">
            @csrf @method('PUT')
            <div class="form-group">
                <label>ID Penerbit</label>
                <input type="text" class="form-control" value="{{ $penerbit->id_penerbit }}" disabled>
            </div>
            <div class="form-group">
                <label>Nama Penerbit</label>
                <input type="text" name="nm_penerbit" class="form-control" value="{{ $penerbit->nm_penerbit }}" required>
            </div>
            <button class="btn btn-primary btn-sm">Update</button>
            <a href="{{ url('/penerbit') }}" class="btn btn-secondary btn-sm">Kembali</a>
        </form>
    </div>
@endsection