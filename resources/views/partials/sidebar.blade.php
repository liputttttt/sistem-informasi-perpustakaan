<!-- Sidebar -->
<ul class="navbar-nav sidebar sidebar-dark accordion sidebar-custom" id="accordionSidebar" style="min-height: 100vh;">

    <!-- Divider -->
    <hr class="sidebar-divider my-0">

    <!-- Dashboard -->
    <li class="nav-item">
        <a class="nav-link" href="{{ url('/dashboard') }}">
            <i class="fas fa-tachometer-alt"></i>
            <span>Dashboard</span>
        </a>
    </li>

    <hr class="sidebar-divider">

    <!-- Menu Siswa -->
    <li class="nav-item">
        <a class="nav-link collapsed" href="#" data-bs-toggle="collapse" data-bs-target="#collapseSiswa"
            aria-expanded="false" aria-controls="collapseSiswa">
            <i class="fas fa-user-graduate"></i>
            <span>Siswa</span>
        </a>
        <div id="collapseSiswa" class="collapse" data-bs-parent="#accordionSidebar">
            <div class="bg-white py-2 collapse-inner rounded">
                <a class="collapse-item" href="{{ url('/siswa/tambah') }}">Tambah Siswa</a>
                <a class="collapse-item" href="{{ url('/siswa') }}">Daftar Siswa</a>
            </div>
        </div>
    </li>

    <!-- Menu Buku -->
    <li class="nav-item">
        <a class="nav-link collapsed" href="#" data-bs-toggle="collapse" data-bs-target="#collapseBuku"
            aria-expanded="false" aria-controls="collapseBuku">
            <i class="fas fa-book"></i>
            <span>Buku</span>
        </a>
        <div id="collapseBuku" class="collapse" data-bs-parent="#accordionSidebar">
            <div class="bg-white py-2 collapse-inner rounded">
                <a class="collapse-item" href="{{ url('/buku/tambah') }}">Tambah Buku</a>
                <a class="collapse-item" href="{{ url('/buku') }}">Daftar Buku</a>
                <a class="collapse-item" href="{{ url('/kategori') }}">Kategori</a>
                <a class="collapse-item" href="{{ url('/pengarang') }}">Pengarang</a>
                <a class="collapse-item" href="{{ url('/penerbit') }}">Penerbit</a>
                <a class="collapse-item" href="{{ url('/rak') }}">Rak</a>
            </div>
        </div>
    </li>

    <!-- Menu Transaksi -->
    <li class="nav-item">
        <a class="nav-link collapsed" href="#" data-bs-toggle="collapse" data-bs-target="#collapseTransaksi"
            aria-expanded="false" aria-controls="collapseTransaksi">
            <i class="fas fa-book-reader"></i>
            <span>Transaksi</span>
        </a>
        <div id="collapseTransaksi" class="collapse" data-bs-parent="#accordionSidebar">
            <div class="bg-white py-2 collapse-inner rounded">
                <a class="collapse-item" href="{{ url('/peminjaman') }}">Peminjaman</a>
                <a class="collapse-item" href="{{ url('/pengembalian') }}">Pengembalian</a>
            </div>
        </div>
    </li>

    <!-- Menu Laporan -->
    <li class="nav-item">
        <a class="nav-link collapsed" href="#" data-bs-toggle="collapse" data-bs-target="#collapseLaporan"
            aria-expanded="false" aria-controls="collapseLaporan">
            <i class="fas fa-file-alt"></i>
            <span>Laporan</span>
        </a>
        <div id="collapseLaporan" class="collapse" data-bs-parent="#accordionSidebar">
            <div class="bg-white py-2 collapse-inner rounded">
                <a class="collapse-item" href="{{ url('/laporan/buku') }}">Laporan Buku</a>
                <a class="collapse-item" href="{{ url('/laporan/peminjaman') }}">Laporan Peminjaman</a>
                <a class="collapse-item" href="{{ url('/laporan/pengembalian') }}">Laporan Pengembalian</a>
            </div>
        </div>
    </li>

    <!-- Menu Petugas -->
    <li class="nav-item">
        <a class="nav-link collapsed" href="#" data-bs-toggle="collapse" data-bs-target="#collapsePetugas"
            aria-expanded="false" aria-controls="collapsePetugas">
            <i class="fas fa-user-cog"></i>
            <span>Petugas</span>
        </a>
        <div id="collapsePetugas" class="collapse" data-bs-parent="#accordionSidebar">
            <div class="bg-white py-2 collapse-inner rounded">
                <a class="collapse-item" href="{{ url('/petugas') }}">Data Petugas</a>
                <a class="collapse-item" href="{{ url('/petugas/tambah') }}">Tambah Petugas</a>
            </div>
        </div>
    </li>

    <!-- Sidebar Toggler -->
    <div class="text-center d-none d-md-inline mt-3 mb-2">
        <button class="rounded-circle border-0" id="sidebarToggle"></button>
    </div>

</ul>
<!-- End of Sidebar -->