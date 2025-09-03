@extends('layouts.master')

@section('title', 'Data Penerbit')

@section('content')
    <div class="container">
        <h4 class="mb-3">Data Penerbit</h4>

        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <a href="{{ url('/penerbit/tambah') }}" class="btn btn-primary btn-sm mb-2">Tambah Penerbit</a>

        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nama Penerbit</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($penerbit as $p)
                    <tr>
                        <td>{{ $p->id_penerbit }}</td>
                        <td>{{ $p->nm_penerbit }}</td>
                        <td>
                            <a href="{{ url('/penerbit/edit/' . $p->id_penerbit) }}" class="btn btn-warning btn-sm">Edit</a>
                            <form action="{{ url('/penerbit/hapus/' . $p->id_penerbit) }}" method="POST"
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