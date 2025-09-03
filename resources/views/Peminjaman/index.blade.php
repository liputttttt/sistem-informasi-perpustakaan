@extends('layouts.master')

@section('title', 'Peminjaman')

@section('content')
    <div class="container-fluid">

        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <div class="card shadow mb-4">
            <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
                <h6 class="m-0 font-weight-bold">Data Peminjaman Buku</h6>
                <a href="{{ route('peminjaman.create') }}" class="btn btn-sm btn-light">
                    <i class="fas fa-plus"></i> Tambah
                </a>
            </div>

            <div class="card-body table-responsive">
                <table class="table table-bordered table-hover table-sm align-middle text-center">
                    <thead class="table-light">
                        <tr>
                            <th>Kode</th>
                            <th>Nama Siswa</th>
                            <th>Judul Buku</th>
                            <th>Tgl Pinjam</th>
                            <th>Tgl Kembali</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($peminjaman as $data)
                            <tr>
                                <td>{{ $data->kd_peminjaman }}</td>
                                <td>{{ $data->siswa->nm_siswa ?? '-' }}</td>
                                <td class="text-start text-wrap">{{ $data->buku->judul_buku ?? '-' }}</td>
                                <td>{{ \Carbon\Carbon::parse($data->tgl_pinjam)->format('d-m-Y') }}</td>
                                <td>{{ \Carbon\Carbon::parse($data->tgl_kembali)->format('d-m-Y') }}</td>
                                <td>
                                    <span class="badge bg-{{ $data->status == 'Dipinjam' ? 'warning text-dark' : 'success' }}">
                                        {{ $data->status }}
                                    </span>
                                </td>
                                <td>
                                    <button class="btn btn-sm btn-info mb-1" data-bs-toggle="modal"
                                        data-bs-target="#detailModal{{ $data->kd_peminjaman }}">
                                        <i class="fas fa-eye"></i>
                                    </button>

                                    @if($data->status == 'Dipinjam')
                                        <a href="{{ route('pengembalian.create', ['kd_peminjaman' => $data->kd_peminjaman]) }}"
                                            class="btn btn-sm btn-success mb-1">
                                            <i class="fas fa-undo"></i>
                                        </a>

                                        @if($data->perpanjangan_count < 1)
                                            <form action="{{ route('peminjaman.perpanjang', $data->kd_peminjaman) }}" method="POST"
                                                class="d-inline">
                                                @csrf
                                                <button class="btn btn-sm btn-warning mb-1"
                                                    onclick="return confirm('Perpanjang peminjaman ini?')">
                                                    <i class="fas fa-clock"></i>
                                                </button>
                                            </form>
                                        @endif
                                    @endif

                                    <form action="{{ route('peminjaman.destroy', $data->kd_peminjaman) }}" method="POST"
                                        class="d-inline" onsubmit="return confirm('Yakin ingin menghapus?')">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn btn-sm btn-danger mb-1">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center text-muted">Belum ada data peminjaman.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>

                <div class="d-flex justify-content-between align-items-center mt-3 flex-wrap">
                    <div class="small text-muted">
                        Menampilkan {{ $peminjaman->count() }} dari {{ $peminjaman->total() }} data
                    </div>
                    <div>
                        {{ $peminjaman->withQueryString()->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Modal Detail Peminjaman --}}
    @foreach ($peminjaman as $data)
        <div class="modal fade" id="detailModal{{ $data->kd_peminjaman }}" tabindex="-1"
            aria-labelledby="detailModalLabel{{ $data->kd_peminjaman }}" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="detailModalLabel{{ $data->kd_peminjaman }}">
                            Detail Peminjaman
                        </h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                    </div>
                    <div class="modal-body text-start">
                        <p><strong>Kode:</strong> {{ $data->kd_peminjaman }}</p>
                        <p><strong>Nama Siswa:</strong> {{ $data->siswa->nm_siswa ?? '-' }}</p>
                        <p><strong>Judul Buku:</strong> {{ $data->buku->judul_buku ?? '-' }}</p>
                        <p><strong>Tanggal Pinjam:</strong> {{ \Carbon\Carbon::parse($data->tgl_pinjam)->format('d-m-Y') }}</p>
                        <p><strong>Tanggal Kembali:</strong> {{ \Carbon\Carbon::parse($data->tgl_kembali)->format('d-m-Y') }}
                        </p>
                        <p><strong>Status:</strong> {{ $data->status }}</p>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                    </div>
                </div>
            </div>
        </div>
    @endforeach
@endsection