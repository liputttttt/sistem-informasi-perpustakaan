@extends('layouts.master')

@section('title', 'Daftar Petugas')

@section('content')
    <div class="container py-4">
        <div class="card shadow-sm border-0">
            <div
                class="card-header bg-primary text-white d-flex justify-content-between align-items-center flex-wrap gap-2">
                <h6 class="mb-0">Daftar Petugas</h6>
                <a href="{{ route('petugas.create') }}" class="btn btn-sm btn-light">
                    <i class="fa fa-plus"></i> Tambah
                </a>
            </div>

            <div class="card-body">
                @if (session('success'))
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                <div class="table-responsive">
                    <table class="table table-sm table-bordered align-middle text-center" style="font-size: 13px;">
                        <thead class="table-dark">
                            <tr>
                                <th>#</th>
                                <th>Foto</th>
                                <th>Username</th>
                                <th>Nama</th>
                                <th>Email</th>
                                <th>JK</th>
                                <th>No HP</th>
                                <th>Jabatan</th>
                                <th>Akses</th>
                                <th>Alamat</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($petugas as $index => $p)
                                <tr>
                                    <td>{{ $index + 1 }}</td>
                                    <td>
                                        @php
                                            $foto = $p->foto ?? 'default.png';
                                            $fotoPath = public_path('foto_petugas/' . $foto);
                                            $fotoUrl = asset('foto_petugas/' . (file_exists($fotoPath) && !is_dir($fotoPath) ? $foto : 'default.png'));
                                        @endphp
                                        <img src="{{ $fotoUrl }}" class="rounded-circle" width="40" height="40"
                                            style="object-fit: cover;">
                                    </td>

                                    <td>{{ $p->username }}</td>
                                    <td>{{ $p->nama }}</td>
                                    <td>{{ $p->email }}</td>
                                    <td>{{ $p->jenis_kelamin }}</td>
                                    <td>{{ $p->no_hp }}</td>
                                    <td>{{ $p->jabatan }}</td>
                                    <td>
                                        <span class="badge bg-{{ $p->hak_akses == 'admin' ? 'danger' : 'info' }}">
                                            {{ ucfirst($p->hak_akses) }}
                                        </span>
                                    </td>
                                    <td>{{ $p->alamat }}</td>
                                    <td>
                                        <a href="{{ route('petugas.edit', $p->id) }}" class="btn btn-sm btn-warning">
                                            <i class="bi bi-pencil-square"></i>
                                        </a>

                                        @if($p->hak_akses !== 'admin')
                                            <button class="btn btn-sm btn-danger" data-bs-toggle="modal"
                                                data-bs-target="#modalHapus{{ $p->id }}">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        @endif

                                        <!-- Modal Hapus -->
                                        <div class="modal fade" id="modalHapus{{ $p->id }}" tabindex="-1"
                                            aria-labelledby="modalHapusLabel{{ $p->id }}" aria-hidden="true">
                                            <div class="modal-dialog modal-sm">
                                                <div class="modal-content">
                                                    <div class="modal-header bg-danger text-white">
                                                        <h6 class="modal-title" id="modalHapusLabel{{ $p->id }}">Konfirmasi</h6>
                                                        <button type="button" class="btn-close btn-close-white"
                                                            data-bs-dismiss="modal"></button>
                                                    </div>
                                                    <div class="modal-body text-center">
                                                        <p>Yakin hapus <strong>{{ $p->nama }}</strong>?</p>
                                                    </div>
                                                    <div class="modal-footer d-flex justify-content-center">
                                                        <form action="{{ route('petugas.destroy', $p->id) }}" method="POST">
                                                            @csrf
                                                            @method('DELETE')
                                                            <button type="submit"
                                                                class="btn btn-sm btn-danger px-3">Hapus</button>
                                                        </form>
                                                        <button type="button" class="btn btn-sm btn-secondary px-3"
                                                            data-bs-dismiss="modal">Batal</button>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <!-- End Modal -->
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="11" class="text-center">Belum ada data petugas.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
@endsection