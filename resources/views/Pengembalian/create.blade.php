@extends('layouts.master')

@section('title', 'Tambah Pengembalian')

@section('content')
    <div class="container-fluid">
        <h4 class="mb-4">Form Pengembalian</h4>

        @if ($errors->any())
            <div class="alert alert-danger">
                <ul>@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
            </div>
        @endif

        <div class="card shadow">
            <div class="card-body">
                <form action="{{ route('pengembalian.store') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label for="kd_peminjaman" class="form-label">Peminjaman</label>
                        <select name="kd_peminjaman" class="form-control" required>
                            <option value="">-- Pilih --</option>
                            @foreach ($peminjaman as $p)
                                <option value="{{ $p->kd_peminjaman }}">
                                    {{ $p->kd_peminjaman }} - {{ $p->siswa->nm_siswa }} - {{ $p->buku->judul_buku }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-3">
                        <label for="tgl_pengembalian" class="form-label">Tanggal Pengembalian Sebenarnya</label>
                        <input type="date" name="tgl_pengembalian" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label for="status_pengembalian" class="form-label">Status (wajib diisi jika buku hilang)</label>
                        <select name="status_pengembalian" class="form-control">
                            <option value="">-- Pilih --</option>
                            <option value="Hilang">Hilang</option>
                        </select>
                        <small class="text-muted">Jika tidak hilang, status akan otomatis ditentukan.</small>
                    </div>

                    <button type="submit" class="btn btn-primary">Simpan</button>
                    <a href="{{ route('pengembalian.index') }}" class="btn btn-secondary">Kembali</a>
                </form>
            </div>
        </div>
    </div>
@endsection