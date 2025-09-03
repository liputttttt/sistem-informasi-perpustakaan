@extends('layouts.master')

@section('title', 'Edit Siswa')

@section('content')

    <div class="container d-flex justify-content-center">
        <div class="card shadow mb-4" style="width: 700px;">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary text-center">Edit Siswa</h6>
            </div>

            <div class="card-body">
                <form action="{{ route('siswa.update', $siswa->nisn) }}" method="POST" enctype="multipart/form-data"
                    autocomplete="off">
                    @csrf
                    @method('PUT')

                    <div class="form-group mb-2">
                        <label class="small font-weight-bold">Nama</label>
                        <input type="text" name="nama" class="form-control form-control-sm"
                            value="{{ old('nama', $siswa->nm_siswa) }}" placeholder="Masukkan nama siswa">
                        @error('nama')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>

                    <div class="form-group mb-2">
                        <label class="small font-weight-bold">NISN</label>
                        <input type="text" name="nisn" class="form-control form-control-sm"
                            value="{{ old('nisn', $siswa->nisn) }}" readonly>
                    </div>

                    <div class="form-group mb-2">
                        <label class="small font-weight-bold">Jenis Kelamin</label>
                        <select name="jenis_kelamin" class="form-control form-control-sm">
                            <option value="Laki-laki" {{ old('jenis_kelamin', $siswa->jenis_kelamin) == 'Laki-laki' ? 'selected' : '' }}>Laki-laki</option>
                            <option value="Perempuan" {{ old('jenis_kelamin', $siswa->jenis_kelamin) == 'Perempuan' ? 'selected' : '' }}>Perempuan</option>
                        </select>
                        @error('jenis_kelamin')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>

                    <div class="form-group mb-2">
                        <label class="small font-weight-bold">Tempat Lahir</label>
                        <input type="text" name="tempat_lahir" class="form-control form-control-sm"
                            value="{{ old('tempat_lahir', $siswa->tempat_lahir) }}" placeholder="Masukkan tempat lahir">
                        @error('tempat_lahir')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>

                    <div class="form-group mb-2">
                        <label class="small font-weight-bold">Tanggal Lahir</label>
                        <input type="date" name="tanggal_lahir" class="form-control form-control-sm"
                            value="{{ old('tanggal_lahir', $siswa->tgl_lahir) }}">
                        @error('tanggal_lahir')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>

                    <div class="form-group mb-2">
                        <label class="small font-weight-bold">Kelas</label>
                        <input type="text" name="kelas" class="form-control form-control-sm"
                            value="{{ old('kelas', $siswa->kelas) }}" placeholder="Masukkan kelas">
                        @error('kelas')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>

                    <div class="form-group mb-2">
                        <label class="small font-weight-bold">Foto</label>
                        <input type="file" name="foto" class="form-control-file" accept="image/*">
                        @if($siswa->foto_siswa)
                            <div class="mt-2">
                                <img src="{{ asset('uploads/foto_siswa/' . $siswa->foto_siswa) }}" alt="Foto Siswa" width="100"
                                    class="img-thumbnail">
                            </div>
                        @endif
                        @error('foto')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>

                    <div class="d-flex justify-content-between mt-3">
                        <a href="{{ route('siswa.index') }}" class="btn btn-secondary btn-sm">Kembali</a>
                        <button type="submit" class="btn btn-primary btn-sm">Simpan Perubahan</button>
                    </div>

                </form>
            </div>
        </div>
    </div>

@endsection