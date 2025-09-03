@extends('layouts.master')

@section('title', 'Edit Petugas')

@section('content')
    <div class="container py-4">
        <div class="card shadow-sm border-0">
            <div class="card-header bg-primary text-white">
                <h6 class="mb-0">Edit Petugas</h6>
            </div>
            <div class="card-body">
                <form action="{{ route('petugas.update', $petugas->id) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label>Username <span class="text-danger">*</span></label>
                            <input type="text" name="username" class="form-control"
                                value="{{ old('username', $petugas->username) }}" required>
                        </div>
                        <div class="col-md-6">
                            <label>Nama Lengkap <span class="text-danger">*</span></label>
                            <input type="text" name="nama" class="form-control" value="{{ old('nama', $petugas->nama) }}"
                                required>
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label>Email <span class="text-danger">*</span></label>
                            <input type="email" name="email" class="form-control"
                                value="{{ old('email', $petugas->email) }}" required>
                        </div>
                        <div class="col-md-6">
                            <label>No HP <span class="text-danger">*</span></label>
                            <input type="text" name="no_hp" class="form-control" value="{{ old('no_hp', $petugas->no_hp) }}"
                                required>
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label>Jenis Kelamin <span class="text-danger">*</span></label>
                            <select name="jenis_kelamin" class="form-select" required>
                                <option value="">-- Pilih Jenis Kelamin --</option>
                                <option value="L" {{ old('jenis_kelamin', $petugas->jenis_kelamin) == 'L' ? 'selected' : '' }}>Laki-laki</option>
                                <option value="P" {{ old('jenis_kelamin', $petugas->jenis_kelamin) == 'P' ? 'selected' : '' }}>Perempuan</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label>Jabatan <span class="text-danger">*</span></label>
                            <select name="jabatan" class="form-select" required>
                                <option value="">-- Pilih Jabatan --</option>
                                <option value="Kepala Perpustakaan" {{ old('jabatan', $petugas->jabatan) == 'Kepala Perpustakaan' ? 'selected' : '' }}>Kepala Perpustakaan</option>
                                <option value="Wali Kelas" {{ old('jabatan', $petugas->jabatan) == 'Wali Kelas' ? 'selected' : '' }}>Wali Kelas</option>
                            </select>
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label>Hak Akses <span class="text-danger">*</span></label>
                            <select name="hak_akses" class="form-select" required>
                                <option value="">-- Pilih Hak Akses --</option>
                                <option value="admin" {{ old('hak_akses', $petugas->hak_akses) == 'admin' ? 'selected' : '' }}>Admin</option>
                                <option value="petugas" {{ old('hak_akses', $petugas->hak_akses) == 'petugas' ? 'selected' : '' }}>Petugas</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label>Alamat <span class="text-danger">*</span></label>
                            <input type="text" name="alamat" class="form-control"
                                value="{{ old('alamat', $petugas->alamat) }}" required>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label>Foto</label>
                        <input type="file" name="foto" class="form-control" onchange="previewFoto(this)">
                        @php
                            $fotoUrl = $petugas->foto && file_exists(public_path('uploads/foto_petugas/' . $petugas->foto))
                                ? asset('uploads/foto_petugas/' . $petugas->foto)
                                : asset('uploads/foto_petugas/default.png');
                        @endphp
                        <img id="preview" src="{{ $fotoUrl }}" class="mt-2 rounded" width="100" height="100"
                            style="object-fit: cover;">
                    </div>

                    <div class="mt-4">
                        <button type="submit" class="btn btn-success">
                            <i class="bi bi-save"></i> Simpan
                        </button>
                        <a href="{{ route('petugas.index') }}" class="btn btn-secondary">
                            <i class="bi bi-arrow-left"></i> Kembali
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        function previewFoto(input) {
            const preview = document.getElementById('preview');
            const file = input.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = function (e) {
                    preview.src = e.target.result;
                }
                reader.readAsDataURL(file);
            }
        }
    </script>
@endsection