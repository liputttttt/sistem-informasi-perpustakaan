@extends('layouts.master')

@section('title', 'Daftar Rak')

@section('content')
    <div class="container">
        <h4 class="mb-3">Daftar Rak</h4>

        <a href="{{ url('/rak/tambah') }}" class="btn btn-success btn-sm mb-3">Tambah Rak</a>

        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>ID Rak</th>
                    <th>Nomor Rak</th>
                    <th>Baris Rak</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($rak as $r)
                    <tr>
                        <td>{{ $r->id_rak }}</td>
                        <td>{{ $r->nmr_rak }}</td>
                        <td>{{ $r->baris_rak }}</td>
                        <td>
                            <a href="{{ url('/rak/edit/' . $r->id_rak) }}" class="btn btn-warning btn-sm">Edit</a>
                            <form action="{{ url('/rak/' . $r->id_rak) }}" method="POST" style="display:inline-block;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endsection