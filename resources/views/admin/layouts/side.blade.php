<nav class="sidenav navbar navbar-vertical fixed-left navbar-expand-xs navbar-light bg-white" id="sidenav-main">
    <div class="scrollbar-inner">
        <!-- Brand -->
        <div class="sidenav-header align-items-center">
            <a class="navbar-brand" href="{{ route('admin') }}">
                <i class="fa fa-utensils text-primary"></i>
                <span class="h2 text-blue">Admin Pengiuban</span>
            </a>
        </div>
        <div class="navbar-inner">
            <!-- Collapse -->
            <div class="collapse navbar-collapse" id="sidenav-collapse-main">
                <!-- Nav items -->
                <ul class="navbar-nav">
                    <li class="nav-item">
                        <a class="nav-link active" href="{{ route('admin') }}">
                            <i class="ni ni-tv-2 text-primary"></i>
                            <span class="nav-link-text">Dashboard</span>
                        </a>
                    </li>
                </ul>
                <!-- Divider -->
                <hr class="my-3">
                <h6 class="navbar-heading p-0 text-muted">
                    <span class="docs-normal">Menu Admin</span>
                </h6>
                <ul class="navbar-nav">
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('admin.makanan.index') }}">
                            <i class="fa fa-utensils text-primary"></i>
                            <span class="nav-link-text">Makanan & Minuman</span>
                        </a>
                    </li>
                </ul>
                <ul class="navbar-nav">
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('meja.index') }}">
                            <i class="fa fa-table text-primary"></i>
                            <span class="nav-link-text">Manajemen Meja</span>
                        </a>
                    </li>
                </ul>
                <ul class="navbar-nav">
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('fasilitas.index') }}">
                            <i class="fa fa-concierge-bell text-primary"></i>
                            <span class="nav-link-text">Manajemen Fasilitas</span>
                        </a>
                    </li>
                </ul>
                <ul class="navbar-nav">
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('reservations.index') }}">
                            <i class="fa fa-edit text-primary"></i>
                            <span class="nav-link-text">Riwayat Pembayaran</span>
                        </a>
                    </li>
                </ul>
                {{-- <ul class="navbar-nav">
                    <li class="nav-item">
                        <a class="nav-link" href="">
                            <i class="fa fa-money-bill-wave text-primary"></i>
                            <span class="nav-link-text">Data Penjualan</span>
                        </a>
                    </li>
                </ul> --}}
                <ul class="navbar-nav">
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('admin.krisar') }}">
                            <i class="fa fa-envelope text-primary"></i>
                            <span class="nav-link-text">Kritik & Saran</span>
                        </a>
                    </li>
                </ul>
                <!-- Divider -->
                {{-- <hr class="my-3">
                <h6 class="navbar-heading p-0 text-muted">
                    <span class="docs-normal">Menu Admin</span>
                </h6> --}}
                <ul class="navbar-nav">
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('admin.profil') }}">
                            <i class="fa fa-home text-primary"></i>
                            <span class="nav-link-text">Profil Usaha</span>
                        </a>
                    </li>
                </ul>
                <ul class="navbar-nav">
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('admin.profil.edit') }}">
                            <i class="fa fa-cog text-primary"></i>
                            <span class="nav-link-text">Edit Profil Usaha</span>
                        </a>
                    </li>
                </ul>
                {{-- <ul class="navbar-nav">
                    <li class="nav-item">
                        <a class="nav-link" href="">
                            <i class="fa fa-money-bill text-primary"></i>
                            <span class="nav-link-text">Metode Pembayaran</span>
                        </a>
                    </li>
                </ul> --}}
                {{-- <ul class="navbar-nav">
                    <li class="nav-item">
                        <a class="nav-link" href="">
                            <i class="fa fa-people-carry text-primary"></i>
                            <span class="nav-link-text">Kelola Pegawai</span>
                        </a>
                    </li>
                </ul> --}}
                {{-- <ul class="navbar-nav">
                    <li class="nav-item">
                        <a class="nav-link" href="">
                            <i class="fa fa-trophy text-primary"></i>
                            <span class="nav-link-text">Pemilihan Pegawai Teladan</span>
                        </a>
                    </li>
                </ul> --}}
            </div>
        </div>
    </div>
</nav>
