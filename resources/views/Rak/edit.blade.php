@extends('layouts.master')

@section('title', 'Edit Rak')

@section('content')
    <div class="container d-flex justify-content-center">
        <div class="card shadow mb-4" style="width: 600px;">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary text-center">Edit Rak</h6>
            </div>

            <div class="card-body">
                <form action="{{ url('/rak' . $rak->id_rak) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="form-group mb-3">
                        <label for="nmr_rak" class="small font-weight-bold">Nomor Rak</label>
                        <input type="text" name="nmr_rak" id="nmr_rak" class="form-control form-control-sm"
                            value="{{ old('nmr_rak', $rak->nmr_rak) }}" placeholder="Masukkan nomor rak" required>
                    </div>

                    <div class="form-group mb-3">
                        <label for="baris_rak" class="small font-weight-bold">Baris Rak</label>
                        <input type="text" name="baris_rak" id="baris_rak" class="form-control form-control-sm"
                            value="{{ old('baris_rak', $rak->baris_rak) }}" placeholder="Masukkan baris rak" required>
                    </div>

                    <div class="d-flex justify-content-between mt-4">
                        <a href="{{ url('/rak') }}" class="btn btn-secondary btn-sm">Kembali</a>
                        <button type="submit" class="btn btn-primary btn-sm">Simpan Perubahan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection