@extends('layouts.master')

@section('title', 'Daftar Siswa')

@section('content')

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    <div class="card shadow mb-4">
        <div class="card-header py-3 d-flex justify-content-between align-items-center flex-wrap gap-2">
            <h6 class="m-0 font-weight-bold text-primary">Data Siswa</h6>
            <a href="{{ route('siswa.create') }}" class="btn btn-sm btn-primary">
                <i class="fas fa-plus"></i> Tambah Siswa
            </a>
        </div>

        <div class="card-body">
            <!-- Form Search -->
            <form action="{{ route('siswa.index') }}" method="GET" class="mb-3">
                <div class="input-group input-group-sm" style="max-width: 300px;">
                    <input type="text" name="search" class="form-control" placeholder="Cari siswa..."
                        value="{{ request('search') }}">
                    <button class="btn btn-primary" type="submit">
                        <i class="fas fa-search"></i>
                    </button>
                </div>
            </form>

            <!-- Tabel Siswa -->
            <div class="table-responsive">
                <table class="table table-bordered table-sm align-middle text-nowrap small">
                    <thead style="background-color: #e3f2fd;">
                        <tr class="text-center">
                            <th>No</th>
                            <th>Nama</th>
                            <th>NISN</th>
                            <th>Jenis Kelamin</th>
                            <th>Tempat & Tanggal Lahir</th>
                            <th>Kelas</th>
                            <th>Foto</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($siswa as $index => $s)
                            <tr>
                                <td class="text-center">{{ $loop->iteration }}</td>
                                <td>{{ $s['nm_siswa'] }}</td>
                                <td>{{ $s['nisn'] }}</td>
                                <td class="text-center">{{ $s['jenis_kelamin'] }}</td>
                                <td>{{ $s['tempat_lahir'] }}, {{ \Carbon\Carbon::parse($s['tgl_lahir'])->format('d-m-Y') }}</td>
                                <td class="text-center">{{ $s['kelas'] }}</td>
                                <td class="text-center">
                                    <img src="{{ asset('uploads/foto_siswa/' . $s['foto_siswa']) }}" alt="Foto"
                                        class="rounded-circle" width="45" height="45">
                                </td>
                                <td class="text-center">
                                    <div class="d-flex flex-wrap justify-content-center gap-1">
                                        <a href="{{ route('siswa.print', $s['nisn']) }}" class="btn btn-sm btn-primary"
                                            target="_blank">
                                            <i class="fas fa-print"></i>
                                        </a>
                                        <a href="{{ route('siswa.edit', $s['nisn']) }}" class="btn btn-sm btn-warning">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <form action="{{ route('siswa.destroy', $s['nisn']) }}" method="POST"
                                            onsubmit="return confirm('Yakin ingin menghapus siswa ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-danger">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            <div class="d-flex justify-content-center">
                {{ $siswa->links() }}
            </div>

        </div> <!-- /.card-body -->
    </div> <!-- /.card -->

@endsection