@extends('layouts.master')

@section('title', 'Pengembalian')

@section('content')
    <div class="container-fluid">

        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <div class="row">
            <div class="col-12 mb-4">
                <div class="card shadow">
                    <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
                        <h6 class="m-0 font-weight-bold">Daftar Pengembalian</h6>
                        <a href="{{ route('pengembalian.create') }}" class="btn btn-sm btn-light">
                            <i class="fas fa-plus"></i> Tambah
                        </a>
                    </div>

                    <div class="card-body table-responsive">
                        <table class="table table-sm table-bordered table-hover align-middle">
                            <thead class="table-light text-center">
                                <tr>
                                    <th>Kode</th>
                                    <th>Nama Siswa</th>
                                    <th>Judul Buku</th>
                                    <th>Tgl Pinjam</th>
                                    <th>Tgl Kembali</th>
                                    <th>Denda</th>
                                    <th>Status</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($pengembalian as $item)
                                                        <tr>
                                                            <td class="text-center">{{ $item->kd_pengembalian }}</td>
                                                            <td>{{ $item->peminjaman->siswa->nm_siswa }}</td>
                                                            <td>{{ $item->peminjaman->buku->judul_buku }}</td>
                                                            <td class="text-center">
                                                                {{ \Carbon\Carbon::parse($item->peminjaman->tgl_pinjam)->format('d-m-Y') }}</td>
                                                            <td class="text-center">
                                                                {{ \Carbon\Carbon::parse($item->tgl_pengembalian)->format('d-m-Y') }}</td>
                                                            <td class="text-end">Rp {{ number_format($item->denda, 0, ',', '.') }}</td>
                                                            <td class="text-center">
                                                                <span class="badge bg-{{ 
                                                                            $item->status_pengembalian == 'Tepat Waktu' ? 'success' :
                                    ($item->status_pengembalian == 'Terlambat' ? 'warning' : 'danger') }}">
                                                                    {{ $item->status_pengembalian }}
                                                                </span>
                                                            </td>
                                                            <td class="text-center">
                                                                <form action="{{ route('pengembalian.destroy', $item->kd_pengembalian) }}"
                                                                    method="POST" class="d-inline"
                                                                    onsubmit="return confirm('Yakin ingin menghapus data ini?')">
                                                                    @csrf
                                                                    @method('DELETE')
                                                                    <button class="btn btn-sm btn-danger" title="Hapus">
                                                                        <i class="fas fa-trash"></i>
                                                                    </button>
                                                                </form>
                                                            </td>
                                                        </tr>
                                @empty
                                    <tr>
                                        <td colspan="8" class="text-center text-muted">Belum ada data pengembalian.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>

                        <div class="d-flex justify-content-between align-items-center mt-3">
                            <div>Menampilkan {{ $pengembalian->count() }} dari {{ $pengembalian->total() }} data</div>
                            {{ $pengembalian->withQueryString()->links() }}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection