@extends('layouts.master')

@section('title', 'Daftar Buku')

@section('content')

    <div class="card shadow mb-4">
        <div class="card-header py-3 d-flex justify-content-between align-items-center flex-wrap gap-2">
            <h6 class="m-0 font-weight-bold text-primary">Data Buku</h6>
            <div class="d-flex flex-wrap gap-2">
                <a href="{{ route('buku.create') }}" class="btn btn-sm btn-primary">
                    <i class="fas fa-plus"></i> Tambah Buku
                </a>
                <a href="{{ route('pengarang.create') }}" class="btn btn-sm btn-success">
                    <i class="fas fa-user-edit"></i> Pengarang
                </a>
                <a href="{{ route('penerbit.create') }}" class="btn btn-sm btn-info">
                    <i class="fas fa-building"></i> Penerbit
                </a>
                <a href="{{ route('kategori.create') }}" class="btn btn-sm btn-warning">
                    <i class="fas fa-book"></i> Kategori
                </a>
                <a href="{{ route('rak.create') }}" class="btn btn-sm btn-secondary">
                    <i class="fas fa-archive"></i> Rak
                </a>
            </div>
        </div>

        <!-- Form Pencarian dan Filter -->
        <form action="{{ route('buku.index') }}" method="GET" class="px-3 pt-3">
            <div class="row g-2">
                <div class="col-md-4">
                    <div class="input-group input-group-sm" style="max-width: 300px;">
                        <input type="text" name="search" class="form-control" placeholder="Cari buku..."
                            value="{{ request('search') }}">
                        <button class="btn btn-primary" type="submit">
                            <i class="fas fa-search"></i>
                        </button>
                    </div>
                </div>

                <div class="col-md-3">
                    <select name="filter_kategori" class="form-control form-control-sm">
                        <option value="">-- Filter Kategori --</option>
                        @foreach($kategoriList as $id => $jenis_buku)
                            <option value="{{ $id }}" {{ request('filter_kategori') == $id ? 'selected' : '' }}>
                                {{ $jenis_buku }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-3">
                    <select name="filter_rak" class="form-control form-control-sm">
                        <option value="">-- Filter Rak --</option>
                        @foreach($rakList as $id => $nmr_rak)
                            <option value="{{ $id }}" {{ request('filter_rak') == $id ? 'selected' : '' }}>
                                {{ $nmr_rak }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-2">
                    <button class="btn btn-success btn-sm w-100" type="submit">
                        <i class="fas fa-filter"></i> Filter
                    </button>
                </div>
            </div>
        </form>

        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-sm align-middle text-nowrap small">
                    <thead style="background-color: #e3f2fd;">
                        <tr class="text-center">
                            <th>No</th>
                            <th>Kode Buku</th>
                            <th>Judul</th>
                            <th>Pengarang</th>
                            <th>Penerbit</th>
                            <th>Tahun</th>
                            <th>Bahasa</th>
                            <th>Stok</th>
                            <th>Kategori</th>
                            <th>Rak</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($buku as $index => $b)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $b->id_buku }}</td>
                                <td>{{ $b->judul_buku }}</td>
                                <td>{{ $b->pengarang->nm_pengarang ?? '-' }}</td>
                                <td>{{ $b->penerbit->nm_penerbit ?? '-' }}</td>
                                <td>{{ $b->thn_terbit ?? '-' }}</td>
                                <td>{{ $b->bahasa }}</td>
                                <td>{{ $b->jumlah }}</td>
                                <td>{{ $b->kategori->jenis_buku ?? '-' }}</td>
                                <td>{{ $b->rak->nmr_rak ?? '-' }}</td>
                                <td class="text-center">
                                    <div class="d-flex justify-content-center flex-wrap gap-1">
                                        <a href="{{ route('buku.edit', $b->id_buku) }}" class="btn btn-warning btn-sm">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <form action="{{ route('buku.destroy', $b->id_buku) }}" method="POST"
                                            onsubmit="return confirm('Yakin mau hapus?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger btn-sm">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="11" class="text-center">Tidak ada data buku.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

@endsection