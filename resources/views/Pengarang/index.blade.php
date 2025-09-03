@extends('layouts.master')

@section('title', 'Data Pengarang')

@section('content')
    <div class="container">
        <h4 class="mb-3">Data Pengarang</h4>

        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <a href="{{ url('/pengarang/tambah') }}" class="btn btn-primary btn-sm mb-2">Tambah Pengarang</a>

        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>ID Pengarang</th>
                    <th>Nama Pengarang</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($pengarang as $p)
                    <tr>
                        <td>{{ $p->id_pengarang }}</td>
                        <td>{{ $p->nm_pengarang }}</td>
                        <td>
                            <a href="{{ url('/pengarang/edit/' . $p->id_pengarang) }}" class="btn btn-warning btn-sm">Edit</a>
                            <form action="{{ url('/pengarang/hapus/' . $p->id_pengarang) }}" method="POST"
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