@extends('layouts.master')

@section('title', 'Detail Peminjaman')

@section('content')
    <div class="container">
        <h4>Detail Peminjaman</h4>
        <ul class="list-group">
            <li class="list-group-item"><strong>Kode:</strong> {{ $peminjaman->kd_peminjaman }}</li>
            <li class="list-group-item"><strong>Nama Siswa:</strong> {{ $peminjaman->siswa->nm_siswa }}</li>
            <li class="list-group-item"><strong>Judul Buku:</strong> {{ $peminjaman->buku->judul_buku }}</li>
            <li class="list-group-item"><strong>Tanggal Pinjam:</strong> {{ $peminjaman->tgl_pinjam }}</li>
            <li class="list-group-item"><strong>Tanggal Kembali:</strong> {{ $peminjaman->tgl_kembali }}</li>
            <li class="list-group-item"><strong>Status:</strong> {{ $peminjaman->status }}</li>
        </ul>
    </div>
@endsection