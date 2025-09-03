@extends('layouts.master')

@section('title', 'Peminjaman')

@section('content')
    <div class="container-fluid">
        <h4 class="mb-4">Peminjaman</h4>

        <div class="row">
            <!-- Daftar Siswa -->
            <div class="col-md-7 mb-4">
                <div class="card shadow">
                    <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
                        <h6 class="m-0 font-weight-bold">Daftar Siswa</h6>
                        <form action="{{ route('peminjaman.create') }}" method="GET" class="d-flex">
                            <input type="text" name="search" class="form-control form-control-sm me-2"
                                placeholder="Cari nama / NISN" value="{{ request('search') }}">
                            <button type="submit" class="btn btn-sm btn-light">
                                <i class="fas fa-search"></i>
                            </button>
                        </form>
                    </div>
                    <div class="card-body table-responsive">
                        <table class="table table-bordered table-hover">
                            <thead class="thead-light">
                                <tr>
                                    <th>NISN</th>
                                    <th>Nama</th>
                                    <th>Kelas</th>
                                    <th class="text-center">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($siswa as $item)
                                    @php
                                        $isSelected = session('selected_siswa') && session('selected_siswa')['nisn'] == $item->nisn;
                                    @endphp
                                    <tr class="{{ $isSelected ? 'table-primary' : '' }}">
                                        <td>{{ $item->nisn }}</td>
                                        <td>{{ $item->nm_siswa }}</td>
                                        <td>{{ $item->kelas }}</td>
                                        <td class="text-center">
                                            <form action="{{ route('peminjaman.selectSiswa', $item->nisn) }}" method="POST">
                                                @csrf
                                                <button type="submit" class="btn btn-sm btn-primary" title="Pilih">
                                                    <i class="fas fa-plus"></i>
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="text-center text-muted">Data siswa tidak ditemukan.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>

                        <div class="d-flex justify-content-between align-items-center mt-2">
                            <div>Menampilkan {{ $siswa->count() }} dari {{ $siswa->total() }} data</div>
                            {{ $siswa->withQueryString()->links() }}
                        </div>
                    </div>
                </div>
            </div>

            <!-- Form Peminjaman -->
            <div class="col-md-5 mb-4">
                <div class="card shadow">
                    <div class="card-header bg-success text-white">
                        <h6 class="m-0 font-weight-bold">Form Peminjaman</h6>
                    </div>
                    <div class="card-body">
                        @if(session('selected_siswa'))
                            @php $selected = session('selected_siswa'); @endphp

                            <p><strong>{{ $selected['nisn'] }} - {{ $selected['nm_siswa'] }}</strong></p>

                            <form action="{{ route('peminjaman.store') }}" method="POST">
                                @csrf
                                <input type="hidden" name="nisn" value="{{ $selected['nisn'] }}">

                                <div class="form-group mb-2">
                                    <label for="tgl_pinjam">Tanggal Pinjam</label>
                                    <input type="date" name="tgl_pinjam" id="tgl_pinjam" class="form-control form-control-sm"
                                        required>
                                </div>

                                <div class="form-group mb-2">
                                    <label for="tgl_kembali">Tanggal Kembali</label>
                                    <input type="date" name="tgl_kembali" id="tgl_kembali" class="form-control form-control-sm"
                                        required>
                                </div>

                                <div class="form-group mb-3">
                                    <label for="id_buku">Pilih Buku</label>
                                    <select name="id_buku" id="id_buku" class="form-control form-control-sm" required>
                                        <option value="">-- Pilih Buku --</option>
                                        @foreach($buku as $bk)
                                            <option value="{{ $bk->id_buku }}">
                                                {{ $bk->judul_buku }} ({{ $bk->id_buku }})
                                            </option>
                                        @endforeach
                                    </select>
                                </div>

                                <button type="submit" class="btn btn-primary btn-sm w-100">
                                    <i class="fas fa-save"></i> Simpan Peminjaman
                                </button>
                            </form>
                        @else
                            <p class="text-muted">Pilih siswa terlebih dahulu dari tabel di samping kiri.</p>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection