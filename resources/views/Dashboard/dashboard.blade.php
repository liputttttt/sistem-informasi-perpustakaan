@extends('layouts.master')

@section('title', 'Dashboard')

@section('content')
    <div class="container-fluid px-0">
        <h1 class="h4 mb-4 text-dark">Dashboard</h1>

        <!-- Card Pembungkus -->
        <div class="card shadow-sm border-0 mb-4 rounded-2 w-100">
            <div class="card-body">
                <div class="row g-3">
                    <!-- Card 1 -->
                    <div class="col-12 col-sm-6 col-lg-3">
                        <div class="card h-100 border-0 shadow-sm" style="background-color: #fdecef; border-radius: 16px;">
                            <div class="card-body d-flex justify-content-between align-items-center">
                                <div>
                                    <div class="small text-muted">Jumlah Siswa</div>
                                    <div class="h5 fw-bold text-dark">{{ $jumlahSiswa }}</div>
                                </div>
                                <div class="rounded-circle d-flex align-items-center justify-content-center"
                                    style="width: 45px; height: 45px; background-color: #f21e3f;">
                                    <i class="fas fa-user-graduate text-white"></i>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Card 2 -->
                    <div class="col-12 col-sm-6 col-lg-3">
                        <div class="card h-100 border-0 shadow-sm" style="background-color: #f5e8ff; border-radius: 16px;">
                            <div class="card-body d-flex justify-content-between align-items-center">
                                <div>
                                    <div class="small text-muted">Jumlah Buku</div>
                                    <div class="h5 fw-bold text-dark">{{ $jumlahBuku }}</div>
                                </div>
                                <div class="rounded-circle d-flex align-items-center justify-content-center"
                                    style="width: 45px; height: 45px; background-color: #7b1fa2;">
                                    <i class="fas fa-book text-white"></i>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Card 3 -->
                    <div class="col-12 col-sm-6 col-lg-3">
                        <div class="card h-100 border-0 shadow-sm" style="background-color: #e8f8f5; border-radius: 16px;">
                            <div class="card-body d-flex justify-content-between align-items-center">
                                <div>
                                    <div class="small text-muted">Peminjaman</div>
                                    <div class="h5 fw-bold text-dark">{{ $jumlahPeminjaman }}</div>
                                </div>
                                <div class="rounded-circle d-flex align-items-center justify-content-center"
                                    style="width: 45px; height: 45px; background-color: #28a745;">
                                    <i class="fas fa-book-reader text-white"></i>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Card 4 -->
                    <div class="col-12 col-sm-6 col-lg-3">
                        <div class="card h-100 border-0 shadow-sm" style="background-color: #eceeff; border-radius: 16px;">
                            <div class="card-body d-flex justify-content-between align-items-center">
                                <div>
                                    <div class="small text-muted">Buku Terlambat</div>
                                    <div class="h5 fw-bold text-dark">{{ $jumlahTerlambat }}</div>
                                </div>
                                <div class="rounded-circle d-flex align-items-center justify-content-center"
                                    style="width: 45px; height: 45px; background-color: #2f53ff;">
                                    <i class="fas fa-exclamation-triangle text-white"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div> <!-- End row -->
            </div> <!-- End card-body -->
        </div> <!-- End Card Pembungkus -->
    </div>
@endsection