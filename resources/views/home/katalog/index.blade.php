@include('home.layouts.header')

<main id="main">
    <!-- ======= Breadcrumbs ======= -->
    <section id="breadcrumbs" class="breadcrumbs">
        <div class="container">
            <div class="d-flex justify-content-between align-items-center">
                <h2>Katalog Menu</h2>
                <ol>
                    <li><a href="{{ url('/') }}">Home</a></li>
                    <li>Katalog Menu</li>
                </ol>
            </div>
        </div>
    </section><!-- End Breadcrumbs -->

    <!-- ======= Filters Section ======= -->
    <section class="py-3 bg-light">
        <div class="container">
            <div class="row">
                <div class="col-md-12">
                    <form method="GET" action="{{ route('home.katalog.index') }}" class="row align-items-center">
                        <div class="col-md-4">
                            <div class="form-group mb-2">
                                <input type="text" class="form-control" name="search" 
                                       placeholder="Cari menu..." 
                                       value="{{ request('search') }}">
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group mb-2">
                                <select class="form-control" name="category">
                                    <option value="">Semua Kategori</option>
                                    @if(isset($categories) && $categories)
                                        @foreach($categories as $category)
                                            <option value="{{ $category }}" {{ request('category') == $category ? 'selected' : '' }}>
                                                {{ $category }}
                                            </option>
                                        @endforeach
                                    @endif
                                </select>
                            </div>
                        </div>
                        <div class="col-md-2">
                            <div class="form-group mb-2">
                                <select class="form-control" name="sort">
                                    <option value="nama_menu" {{ request('sort') == 'nama_menu' ? 'selected' : '' }}>Nama A-Z</option>
                                    <option value="harga" {{ request('sort') == 'harga' ? 'selected' : '' }}>Harga Terendah</option>
                                    <option value="created_at" {{ request('sort') == 'created_at' ? 'selected' : '' }}>Terbaru</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <button type="submit" class="btn btn-primary btn-sm mr-2">
                                <i class="fas fa-search"></i> Cari
                            </button>
                            <a href="{{ route('home.katalog.index') }}" class="btn btn-secondary btn-sm">
                                <i class="fas fa-refresh"></i> Reset
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </section>

    <!-- ======= Event List Section ======= -->
    <section id="event-list" class="event-list">
        <div class="container">
            @if(session('error'))
                <div class="alert alert-warning alert-dismissible fade show" role="alert">
                    <i class="fas fa-exclamation-triangle"></i> {{ session('error') }}
                    <button type="button" class="close" data-dismiss="alert">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
            @endif

            @if(isset($menus) && $menus && $menus->count() > 0)
                <div class="row">
                    @foreach ($menus as $item)
                        <div class="col-lg-3 col-md-4 col-sm-6 mb-4 d-flex align-items-stretch">
                            <div class="card w-100 shadow-sm hover-card">
                                <div class="card-img-container" style="position: relative; overflow: hidden;">
                                    @php
                                        // Handle different image field names and paths
                                        $imagePath = '';
                                        if ($item->gambar && $item->gambar->first()) {
                                            $firstImage = $item->gambar->first();
                                            if (isset($firstImage->gambar)) {
                                                $imagePath = $firstImage->gambar;
                                            } elseif (isset($firstImage->path)) {
                                                $imagePath = $firstImage->path;
                                            } elseif (isset($firstImage->file_path)) {
                                                $imagePath = $firstImage->file_path;
                                            }
                                            
                                            // Ensure storage path
                                            if ($imagePath && !str_starts_with($imagePath, 'storage/')) {
                                                if (str_starts_with($imagePath, 'public/')) {
                                                    $imagePath = str_replace('public/', 'storage/', $imagePath);
                                                } elseif (!str_starts_with($imagePath, 'http')) {
                                                    $imagePath = 'storage/' . ltrim($imagePath, '/');
                                                }
                                            }
                                        }
                                    @endphp

                                    @if($imagePath)
                                        <img style="object-fit: cover; height: 250px; width: 100%; transition: transform 0.3s;"
                                             src="{{ asset($imagePath) }}" 
                                             alt="{{ $item->nama_menu }}"
                                             onerror="this.style.display='none'; this.nextElementSibling.style.display='block';" />
                                        
                                        <!-- Fallback image -->
                                        {{-- <div style="display: none; height: 250px; background: #f8f9fa; display: flex; align-items: center; justify-content: center; border-bottom: 1px solid #dee2e6;">
                                            <div class="text-center text-muted">
                                                <i class="fas fa-image fa-2x mb-2"></i>
                                                <p class="mb-0">No Image</p>
                                            </div>
                                        </div> --}}
                                    @else
                                        <!-- No image placeholder -->
                                        <div style="height: 250px; background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%); display: flex; align-items: center; justify-content: center; border-bottom: 1px solid #dee2e6;">
                                            <div class="text-center text-muted">
                                                <i class="fas fa-utensils fa-3x mb-2"></i>
                                                <p class="mb-0">{{ $item->nama_menu }}</p>
                                            </div>
                                        </div>
                                    @endif

                                    <!-- Category badge -->
                                    @if($item->kategori)
                                        <span class="badge badge-primary" style="position: absolute; top: 10px; left: 10px;">
                                            {{ $item->kategori }}
                                        </span>
                                    @endif
                                </div>

                                <div class="card-body d-flex flex-column">
                                    <h5 class="card-title font-weight-bold">{{ $item->nama_menu }}</h5>
                                    
                                    @if($item->detail_menu)
                                        <p class="card-text text-muted small flex-grow-1">
                                            {{ Str::limit($item->detail_menu, 80) }}
                                        </p>
                                    @endif
                                    
                                    <div class="mt-auto">
                                        <div class="d-flex justify-content-between align-items-center">
                                            <span class="h5 text-success mb-0 font-weight-bold">
                                                Rp {{ number_format($item->harga, 0, ',', '.') }}
                                            </span>
                                            <!-- FIXED: Ensure ID parameter is passed correctly -->
                                            <a href="{{ url('/katalog/' . $item->id_menu) }}" 
                                               class="btn btn-primary btn-sm">
                                                <i class="fas fa-eye"></i> Detail
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>

                <!-- Pagination -->
                @if(method_exists($menus, 'hasPages') && $menus->hasPages())
                    <div class="row">
                        <div class="col-12">
                            <nav class="d-flex justify-content-center">
                                {{ $menus->links('vendor.pagination.bootstrap-4') }}
                            </nav>
                        </div>
                    </div>
                @endif

                <!-- Results info -->
                <div class="row mt-3">
                    <div class="col-12 text-center">
                        <small class="text-muted">
                            @if(method_exists($menus, 'total'))
                                Menampilkan {{ $menus->count() }} dari {{ $menus->total() }} menu
                            @else
                                Menampilkan {{ $menus->count() }} menu
                            @endif
                            @if(request('search'))
                                untuk pencarian "{{ request('search') }}"
                            @endif
                            @if(request('category'))
                                dalam kategori "{{ request('category') }}"
                            @endif
                        </small>
                    </div>
                </div>

            @else
                <!-- No menus found -->
                <div class="row">
                    <div class="col-12">
                        <div class="text-center py-5">
                            <i class="fas fa-search fa-4x text-muted mb-3"></i>
                            
                            @if(request('search') || request('category'))
                                <h4 class="text-muted">Tidak ada menu ditemukan</h4>
                                <p class="text-muted">
                                    Coba ubah kata kunci pencarian atau pilih kategori lain.
                                </p>
                                <a href="{{ route('home.katalog.index') }}" class="btn btn-primary mt-3">
                                    <i class="fas fa-refresh"></i> Lihat Semua Menu
                                </a>
                            @else
                                <h4 class="text-muted">Belum ada menu tersedia</h4>
                                <p class="text-muted">
                                    Menu sedang dalam tahap persiapan. Silakan kembali lagi nanti.
                                </p>
                                <a href="{{ url('/') }}" class="btn btn-primary mt-3">
                                    <i class="fas fa-home"></i> Kembali ke Home
                                </a>
                            @endif
                        </div>
                    </div>
                </div>
            @endif
        </div>
    </section><!-- End Event List Section -->

    <!-- Quick Stats Section -->
    @if(isset($menus) && $menus && $menus->count() > 0)
        <section class="py-4 bg-light">
            <div class="container">
                <div class="row text-center">
                    <div class="col-md-3">
                        <div class="card border-0 bg-transparent">
                            <div class="card-body">
                                <i class="fas fa-utensils fa-2x text-primary mb-2"></i>
                                <h5>{{ $menus->count() }}</h5>
                                <small class="text-muted">Menu Tersedia</small>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card border-0 bg-transparent">
                            <div class="card-body">
                                <i class="fas fa-tags fa-2x text-success mb-2"></i>
                                <h5>{{ $categories ? $categories->count() : 0 }}</h5>
                                <small class="text-muted">Kategori</small>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card border-0 bg-transparent">
                            <div class="card-body">
                                <i class="fas fa-star fa-2x text-warning mb-2"></i>
                                <h5>Premium</h5>
                                <small class="text-muted">Kualitas</small>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card border-0 bg-transparent">
                            <div class="card-body">
                                <i class="fas fa-clock fa-2x text-info mb-2"></i>
                                <h5>Fresh</h5>
                                <small class="text-muted">Setiap Hari</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    @endif
</main><!-- End #main -->

@include('home.layouts.footer')

<style>
.hover-card {
    transition: transform 0.3s ease, box-shadow 0.3s ease;
    border: none;
    border-radius: 10px;
    overflow: hidden;
}

.hover-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 10px 25px rgba(0,0,0,0.1);
}

.hover-card:hover img {
    transform: scale(1.05);
}

.card-img-container {
    border-radius: 10px 10px 0 0;
}

.badge {
    font-size: 0.7rem;
    padding: 0.3rem 0.6rem;
}

.btn-sm {
    font-size: 0.8rem;
    padding: 0.4rem 0.8rem;
}

.form-control {
    border-radius: 5px;
    border: 1px solid #dee2e6;
}

.form-control:focus {
    border-color: #007bff;
    box-shadow: 0 0 0 0.2rem rgba(0,123,255,.25);
}

@media (max-width: 768px) {
    .col-lg-3.col-md-4.col-sm-6 {
        margin-bottom: 1rem;
    }
    
    .hover-card:hover {
        transform: none;
    }
}
</style>