<!-- Topbar -->
<nav class="navbar navbar-expand navbar-light bg-white topbar mb-3 static-top shadow"
    style="padding: 0.5rem 1rem; height: 60px;">

    <!-- Logo dan Judul -->
    <div class="d-flex align-items-center">
        <img src="{{ asset('img/logosd.jpg') }}" alt="Logo" style="height: 40px; margin-right: 10px;">
        <span class="font-weight-bold" style="color: #3c3c3c;">
            Sistem Informasi Perpustakaan SD Pakem Purworejo
        </span>
    </div>

    <!-- Spacer -->
    <div class="ms-auto"></div>

    <!-- Topbar Navbar -->
    <ul class="navbar-nav">

        <!-- Nav Item - User Information -->
        <li class="nav-item dropdown no-arrow">
            <a class="nav-link dropdown-toggle" href="#" id="userDropdown" role="button" data-bs-toggle="dropdown"
                aria-expanded="false">
                <span class="me-2 d-none d-lg-inline text-gray-600 small">
                    {{ Auth::user()->nama }}
                </span>
                <i class="fas fa-user-circle fa-2x text-gray-600"></i>
            </a>

            <!-- Dropdown - User -->
            <ul class="dropdown-menu dropdown-menu-end shadow animated--grow-in" aria-labelledby="userDropdown">
                <li>
                    <a class="dropdown-item" href="#">
                        <i class="fas fa-user fa-sm fa-fw me-2 text-gray-400"></i> Profile
                    </a>
                </li>
                <li>
                    <a class="dropdown-item" href="#">
                        <i class="fas fa-cogs fa-sm fa-fw me-2 text-gray-400"></i> Settings
                    </a>
                </li>
                <li>
                    <hr class="dropdown-divider">
                </li>
                <li>
                    <a class="dropdown-item" href="#" data-bs-toggle="modal" data-bs-target="#logoutModal">
                        <i class="fas fa-sign-out-alt fa-sm fa-fw me-2 text-gray-400"></i> Logout
                    </a>
                </li>
            </ul>
        </li>

    </ul>
</nav>
<!-- End of Topbar -->