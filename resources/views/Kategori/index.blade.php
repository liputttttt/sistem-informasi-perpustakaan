@extends('layouts.master')

@section('title', 'Kategori Buku')

@section('content')
    <div class="container">
        <h4 class="mb-3">Kategori Buku</h4>

        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <a href="{{ url('/kategori/tambah') }}" class="btn btn-primary btn-sm mb-2">Tambah Kategori</a>

        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>ID Kategori</th>
                    <th>Jenis Buku</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($kategori as $k)
                    <tr>
                        <td>{{ $k->id_kategori }}</td>
                        <td>{{ $k->jenis_buku }}</td>
                        <td>
                            <a href="{{ url('/kategori/edit/' . $k->id_kategori) }}" class="btn btn-warning btn-sm">Edit</a>
                            <form action="{{ url('/kategori/hapus/' . $k->id_kategori) }}" method="POST"
                                style="display:inline;">
                                @csrf @method('DELETE')
                                <button onclick="return confirm('Yakin ingin menghapus?')"
                                    class="btn btn-danger btn-sm">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endsection