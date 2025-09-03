@extends('layouts.master')

@section('title', 'Edit Buku')

@section('content')
    <div class="container d-flex justify-content-center">
        <div class="card shadow mb-4" style="width: 800px;">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary text-center">Edit Buku</h6>
            </div>

            <div class="card-body">
                <form action="{{ route('buku.update', $buku->id_buku) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="row">
                        <!-- Kode Buku -->
                        <div class="col-md-6 mb-2">
                            <label for="id_buku" class="small font-weight-bold">Kode Buku</label>
                            <input type="text" name="id_buku" id="id_buku" class="form-control form-control-sm"
                                value="{{ old('id_buku', $buku->id_buku) }}" readonly>
                        </div>

                        <!-- Judul Buku -->
                        <div class="col-md-6 mb-2">
                            <label for="judul_buku" class="small font-weight-bold">Judul Buku</label>
                            <input type="text" name="judul_buku" id="judul_buku" class="form-control form-control-sm"
                                value="{{ old('judul_buku', $buku->judul_buku) }}" required>
                        </div>

                        <!-- Pengarang -->
                        <div class="col-md-6 mb-2">
                            <label for="id_pengarang" class="small font-weight-bold">Pengarang</label>
                            <select name="id_pengarang" id="id_pengarang" class="form-control form-control-sm" required>
                                <option value="" disabled>-- Pilih Pengarang --</option>
                                @foreach($pengarangList as $id => $nama)
                                    <option value="{{ $id }}" {{ old('id_pengarang', $buku->id_pengarang) == $id ? 'selected' : '' }}>{{ $nama }}</option>
                                @endforeach
                            </select>
                        </div>

                        <!-- Penerbit -->
                        <div class="col-md-6 mb-2">
                            <label for="id_penerbit" class="small font-weight-bold">Penerbit</label>
                            <select name="id_penerbit" id="id_penerbit" class="form-control form-control-sm" required>
                                <option value="" disabled>-- Pilih Penerbit --</option>
                                @foreach($penerbitList as $id => $nama)
                                    <option value="{{ $id }}" {{ old('id_penerbit', $buku->id_penerbit) == $id ? 'selected' : '' }}>{{ $nama }}</option>
                                @endforeach
                            </select>
                        </div>

                        <!-- Tahun Terbit -->
                        <div class="col-md-6 mb-2">
                            <label for="thn_terbit" class="small font-weight-bold">Tahun Terbit</label>
                            <input type="number" name="thn_terbit" id="thn_terbit" class="form-control form-control-sm"
                                value="{{ old('thn_terbit', $buku->thn_terbit) }}" required>
                        </div>

                        <!-- Bahasa -->
                        <div class="col-md-6 mb-2">
                            <label for="bahasa" class="small font-weight-bold">Bahasa</label>
                            <input type="text" name="bahasa" id="bahasa" class="form-control form-control-sm"
                                value="{{ old('bahasa', $buku->bahasa) }}" required>
                        </div>

                        <!-- Jumlah -->
                        <div class="col-md-6 mb-2">
                            <label for="jumlah" class="small font-weight-bold">Jumlah</label>
                            <input type="number" name="jumlah" id="jumlah" class="form-control form-control-sm"
                                value="{{ old('jumlah', $buku->jumlah) }}" required>
                        </div>

                        <!-- Kategori -->
                        <div class="col-md-6 mb-2">
                            <label for="id_kategori" class="small font-weight-bold">Kategori</label>
                            <select name="id_kategori" id="id_kategori" class="form-control form-control-sm" required>
                                <option value="" disabled>-- Pilih Kategori --</option>
                                @foreach($kategoriList as $id => $nama)
                                    <option value="{{ $id }}" {{ old('id_kategori', $buku->id_kategori) == $id ? 'selected' : '' }}>{{ $nama }}</option>
                                @endforeach
                            </select>
                        </div>

                        <!-- Rak -->
                        <div class="col-md-6 mb-2">
                            <label for="id_rak" class="small font-weight-bold">No. Rak</label>
                            <select name="id_rak" id="id_rak" class="form-control form-control-sm" required>
                                <option value="" disabled>-- Pilih No. Rak --</option>
                                @foreach($rakList as $id => $nmrRak)
                                    <option value="{{ $id }}" {{ old('id_rak', $buku->id_rak) == $id ? 'selected' : '' }}>
                                        {{ $nmrRak }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <!-- Tombol -->
                    <div class="d-flex justify-content-between mt-3">
                        <a href="{{ route('buku.index') }}" class="btn btn-secondary btn-sm">Kembali</a>
                        <button type="submit" class="btn btn-primary btn-sm">Simpan Perubahan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection