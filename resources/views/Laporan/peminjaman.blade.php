@extends('layouts.master')

@section('title', 'Laporan Peminjaman')

@section('content')
<div class="container-fluid">

    {{-- Header khusus print --}}
    <div class="print-header d-none d-print-flex align-items-center mb-3" style="gap: 20px; border-bottom: 1px solid black; padding-bottom: 10px;">
        <div style="flex-shrink: 0;">
            <img src="{{ asset('img/logosd.jpg') }}" alt="Logo Perpustakaan" style="width: 80px;">
        </div>
        <div style="flex-grow: 1; text-align: left;">
            <h2 style="font-weight: bold; margin-bottom: 0;">Laporan Peminjaman</h2>
            <h3 style="font-weight: bold; margin-bottom: 0;">Perpustakaan SD Negeri Pakem</h3>
            <p style="margin: 0;">Alamat: Desa Pakem, Kecamatan Gebang, Kabupaten Purworejo (Kode Pos 54191)</p>
            <p style="margin: 0;">
                Bulan:
                {{ request('bulan') ? ['','Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember'][request('bulan')] : 'Semua' }} |
                Tahun: {{ request('tahun') ?? 'Semua' }}
            </p>
        </div>
    </div>

    {{-- Form filter bulan & tahun --}}
    <form action="{{ route('laporan.peminjaman') }}" method="GET" class="mb-4 row g-2 align-items-center">
        <div class="col-auto">
            <label for="bulan" class="col-form-label">Bulan:</label>
        </div>
        <div class="col-auto">
            <select name="bulan" id="bulan" class="form-select">
                <option value="">-- Semua Bulan --</option>
                @foreach([
                    1 => 'Januari', 2 => 'Februari', 3 => 'Maret',
                    4 => 'April', 5 => 'Mei', 6 => 'Juni',
                    7 => 'Juli', 8 => 'Agustus', 9 => 'September',
                    10 => 'Oktober', 11 => 'November', 12 => 'Desember'
                ] as $num => $name)
                    <option value="{{ $num }}" {{ request('bulan') == $num ? 'selected' : '' }}>
                        {{ $name }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="col-auto">
            <label for="tahun" class="col-form-label">Tahun:</label>
        </div>
        <div class="col-auto">
            <select name="tahun" id="tahun" class="form-select">
                <option value="">-- Semua Tahun --</option>
                @foreach($tahunList as $tahunOption)
                    <option value="{{ $tahunOption }}" {{ request('tahun') == $tahunOption ? 'selected' : '' }}>
                        {{ $tahunOption }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="col-auto">
            <button type="submit" class="btn btn-success btn-sm">Filter</button>
        </div>
    </form>

    {{-- Tabel data peminjaman --}}
    <div class="card shadow mb-4">
        <div class="card-header py-3 d-flex justify-content-between align-items-center">
            <h6 class="m-0 font-weight-bold text-primary">Laporan Peminjaman</h6>
            <button onclick="window.print()" class="btn btn-primary btn-sm">
                <i class="fas fa-print"></i> Cetak
            </button>
        </div>
        <div class="card-body table-responsive">
            <table class="table table-bordered table-hover">
                <thead class="thead-light">
                    <tr>
                        <th>No</th>
                        <th>Kode Peminjaman</th>
                        <th>Tanggal Peminjaman</th>
                        <th>Siswa</th>
                        <th>Judul Buku</th>
                        <th>Petugas</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($data as $no => $p)
                        <tr>
                            <td>{{ $no + 1 }}</td>
                            <td>{{ $p->kd_peminjaman }}</td>
                            <td>{{ \Carbon\Carbon::parse($p->tgl_pinjam)->format('d-m-Y') }}</td>
                            <td>{{ $p->siswa->nm_siswa ?? '-' }}</td>
                            <td>{{ $p->buku->judul_buku ?? '-' }}</td>
                            <td>{{ $p->user->nama ?? '-' }}</td>
                            <td>{{ $p->status }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center text-muted">Data peminjaman kosong</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- Footer tanda tangan --}}
    <div class="print-footer d-none d-print-block" style="margin-top: 60px; width: 100%;">
        <table style="width: 100%; text-align: center; font-size: 13pt;">
            <tr>
                <td>
                    Kepala Sekolah<br><br><br><br>
                    <u>Barno, S.Pd</u><br>
                    NIP. 19650101 199001 1 001
                </td>
                <td>
                    Koordinator Perpustakaan<br><br><br><br>
                    <u>Ngatini, S.Pd</u><br>
                    NIP. 19700303 199703 2 002
                </td>
            </tr>
        </table>
    </div>
</div>

{{-- CSS khusus untuk cetak --}}
<style>
@media print {
    body * {
        visibility: hidden;
    }
    .container-fluid, .container-fluid * {
        visibility: visible;
    }
    .container-fluid {
        position: absolute;
        left: 0;
        top: 0;
        width: 100%;
        padding: 10px 30px;
        font-size: 13pt;
        background: white;
    }
    button, form {
        display: none !important;
    }
    table {
        border-collapse: collapse;
        width: 100%;
    }
    th, td {
        border: 1px solid black;
        padding: 6px 8px;
        text-align: left;
    }
    thead {
        background-color: #ddd !important;
    }
    tr {
        page-break-inside: avoid;
    }
    .print-footer {
        position: fixed;
        bottom: 40px;
        left: 0;
        right: 0;
        width: 100%;
    }
    .print-footer table td {
        vertical-align: bottom;
        padding: 0 50px;
    }
}
</style>
@endsection
