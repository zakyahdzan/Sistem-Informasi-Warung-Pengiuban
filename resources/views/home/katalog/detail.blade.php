@include('home.layouts.header')

<main id="main">
  <!-- ======= Breadcrumbs ======= -->
  <section id="breadcrumbs" class="breadcrumbs">
    <div class="container">
      <div class="d-flex justify-content-between align-items-center">
        <h2>Detail Menu</h2>
        <ol>
          <li><a href="{{ url('/') }}">Home</a></li>
          <li><a href="{{ url('/katalog') }}">Katalog Menu</a></li>
          <li>{{ $menu->nama_menu ?? 'Detail Menu' }}</li>
        </ol>
      </div>
    </div>
  </section><!-- End Breadcrumbs -->

  <!-- ======= Detail Menu Section ======= -->
  <section id="gallery" class="gallery">
    <div class="container">
      @if(isset($menu) && $menu)
        <div class="section-title">
          <h2>{{ $menu->nama_menu }}</h2>
          <p><strong>Jenis:</strong> {{ $menu->kategori }}</p>
          <p><strong>Harga:</strong> Rp {{ number_format($menu->harga, 0, ',', '.') }}</p>
          @if($menu->detail_menu)
            <div class="mt-3">
              <h5>Deskripsi:</h5>
              <p class="text-muted">{{ $menu->detail_menu }}</p>
            </div>
          @endif
        </div>

        <div class="row gallery-container">
          @if($menu->gambar && $menu->gambar->count() > 0)
            @foreach ($menu->gambar as $gambar)
              <div class="col-lg-4 col-md-6 gallery-item filter-home">
                <div class="gallery-wrap">
                  @php
                    // Handle different possible image path formats
                    $imagePath = '';
                    if (isset($gambar->gambar)) {
                      // If the field is named 'gambar'
                      $imagePath = $gambar->gambar;
                    } elseif (isset($gambar->path)) {
                      // If the field is named 'path'
                      $imagePath = $gambar->path;
                    } elseif (isset($gambar->file_path)) {
                      // Alternative field name
                      $imagePath = $gambar->file_path;
                    }
                    
                    // Ensure proper asset path
                    if ($imagePath && !str_starts_with($imagePath, 'storage/')) {
                      if (str_starts_with($imagePath, 'public/')) {
                        $imagePath = str_replace('public/', 'storage/', $imagePath);
                      } elseif (!str_starts_with($imagePath, 'http')) {
                        $imagePath = 'storage/' . ltrim($imagePath, '/');
                      }
                    }
                  @endphp
                  
                  @if($imagePath)
                    <img style="object-fit: cover; height: 350px; width: 100%;" 
                         src="{{ asset($imagePath) }}" 
                         class="img-fluid" 
                         alt="{{ $menu->nama_menu }}"
                         onerror="this.style.display='none'; this.nextElementSibling.style.display='block';">
                    
                    <!-- Fallback if image fails to load -->
                    {{-- <div style="display: none; height: 350px; background: #f8f9fa; display: flex; align-items: center; justify-content: center; border: 1px solid #dee2e6;">
                      <div class="text-center text-muted">
                        <i class="fas fa-image fa-3x mb-2"></i>
                        <p>Gambar tidak tersedia</p>
                      </div> --}}
                    </div>
                  @else
                    <!-- No image placeholder -->
                    <div style="height: 350px; background: #f8f9fa; display: flex; align-items: center; justify-content: center; border: 1px solid #dee2e6;">
                      <div class="text-center text-muted">
                        <i class="fas fa-image fa-3x mb-2"></i>
                        <p>Tidak ada gambar</p>
                      </div>
                    </div>
                  @endif
                  
                  <div class="gallery-info">
                    <h4>{{ $menu->nama_menu }}</h4>
                    <p>{{ Str::limit($menu->detail_menu ?? 'Deskripsi tidak tersedia', 50) }}</p>
                    <div class="gallery-links">
                      @if($imagePath)
                        <a href="{{ asset($imagePath) }}" class="glightbox" title="{{ $menu->detail_menu ?? $menu->nama_menu }}">
                          <i class="bx bx-plus"></i>
                        </a>
                      @endif
                      <!-- Add link back to katalog -->
                      <a href="{{ route('home.katalog.index') }}" title="Kembali ke Katalog">
                        <i class="bx bx-arrow-back"></i>
                      </a>
                    </div>
                  </div>
                </div>
              </div>
            @endforeach
          @else
            <!-- No images available -->
            <div class="col-12">
              <div class="text-center py-5">
                <i class="fas fa-images fa-4x text-muted mb-3"></i>
                <h4 class="text-muted">Belum ada gambar untuk menu ini</h4>
                <p class="text-muted">Gambar akan segera ditambahkan.</p>
                <a href="{{ route('home.katalog.index') }}" class="btn btn-primary mt-3">
                  <i class="fas fa-arrow-left"></i> Kembali ke Katalog
                </a>
              </div>
            </div>
          @endif
        </div>

        <!-- Menu Details Card -->
        <div class="row mt-5">
          <div class="col-lg-8 mx-auto">
            <div class="card shadow">
              <div class="card-header bg-primary text-white">
                <h5 class="mb-0"><i class="fas fa-info-circle"></i> Informasi Menu</h5>
              </div>
              <div class="card-body">
                <div class="row">
                  <div class="col-md-6">
                    <h6><strong>Nama Menu:</strong></h6>
                    <p>{{ $menu->nama_menu }}</p>
                  </div>
                  <div class="col-md-6">
                    <h6><strong>Kategori:</strong></h6>
                    <p>{{ $menu->kategori }}</p>
                  </div>
                </div>
                <div class="row">
                  <div class="col-md-6">
                    <h6><strong>Harga:</strong></h6>
                    <p class="h5 text-success">Rp {{ number_format($menu->harga, 0, ',', '.') }}</p>
                  </div>
                  <div class="col-md-6">
                    <h6><strong>Status:</strong></h6>
                    <p>
                      <span class="badge badge-success">Tersedia</span>
                    </p>
                  </div>
                </div>
                @if($menu->detail_menu)
                  <div class="row">
                    <div class="col-12">
                      <h6><strong>Deskripsi Lengkap:</strong></h6>
                      <p class="text-justify">{{ $menu->detail_menu }}</p>
                    </div>
                  </div>
                @endif
                
                <!-- Action Buttons -->
                <div class="text-center mt-4">
                  <a href="{{ route('home.katalog.index') }}" class="btn btn-outline-primary">
                    <i class="fas fa-arrow-left"></i> Kembali ke Katalog
                  </a>
                  <a href="{{ route('reservasi.create') }}" class="btn btn-success ml-2">
                    <i class="fas fa-calendar-plus"></i> Pesan Sekarang
                  </a>
                </div>
              </div>
            </div>
          </div>
        </div>

        <!-- Related Menus Section -->
        @if(isset($relatedMenus) && $relatedMenus->count() > 0)
          <div class="row mt-5">
            <div class="col-12">
              <div class="section-title">
                <h3>Menu Sejenis Lainnya</h3>
                <p>Kategori: {{ $menu->kategori }}</p>
              </div>
            </div>
          </div>
          
          <div class="row">
            @foreach($relatedMenus as $relatedMenu)
              <div class="col-lg-3 col-md-6 mb-4">
                <div class="card h-100 shadow-sm">
                  @if($relatedMenu->gambar && $relatedMenu->gambar->first())
                    @php
                      $relatedImagePath = '';
                      $firstRelatedImage = $relatedMenu->gambar->first();
                      if (isset($firstRelatedImage->gambar)) {
                        $relatedImagePath = $firstRelatedImage->gambar;
                      } elseif (isset($firstRelatedImage->path)) {
                        $relatedImagePath = $firstRelatedImage->path;
                      }
                      
                      if ($relatedImagePath && !str_starts_with($relatedImagePath, 'storage/')) {
                        if (str_starts_with($relatedImagePath, 'public/')) {
                          $relatedImagePath = str_replace('public/', 'storage/', $relatedImagePath);
                        } elseif (!str_starts_with($relatedImagePath, 'http')) {
                          $relatedImagePath = 'storage/' . ltrim($relatedImagePath, '/');
                        }
                      }
                    @endphp
                    
                    @if($relatedImagePath)
                      <img src="{{ asset($relatedImagePath) }}" 
                           class="card-img-top" 
                           style="height: 200px; object-fit: cover;" 
                           alt="{{ $relatedMenu->nama_menu }}">
                    @else
                      <div class="card-img-top bg-light d-flex align-items-center justify-content-center" style="height: 200px;">
                        <i class="fas fa-image fa-2x text-muted"></i>
                      </div>
                    @endif
                  @else
                    <div class="card-img-top bg-light d-flex align-items-center justify-content-center" style="height: 200px;">
                      <i class="fas fa-image fa-2x text-muted"></i>
                    </div>
                  @endif
                  
                  <div class="card-body d-flex flex-column">
                    <h6 class="card-title">{{ $relatedMenu->nama_menu }}</h6>
                    <p class="card-text text-muted small">{{ Str::limit($relatedMenu->detail_menu ?? 'Deskripsi tidak tersedia', 60) }}</p>
                    <div class="mt-auto">
                      <div class="d-flex justify-content-between align-items-center">
                        <span class="h6 text-success mb-0">Rp {{ number_format($relatedMenu->harga, 0, ',', '.') }}</span>
                        <a href="{{ url('/katalog/' . $relatedMenu->id) }}" class="btn btn-sm btn-outline-primary">
                          Lihat Detail
                        </a>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            @endforeach
          </div>
        @endif

      @else
        <!-- Menu not found -->
        <div class="container">
          <div class="row">
            <div class="col-12">
              <div class="text-center py-5">
                <i class="fas fa-exclamation-triangle fa-4x text-warning mb-3"></i>
                <h2 class="text-muted">Menu Tidak Ditemukan</h2>
                <p class="text-muted">Maaf, menu yang Anda cari tidak tersedia atau telah dihapus.</p>
                <a href="{{ route('home.katalog.index') }}" class="btn btn-primary mt-3">
                  <i class="fas fa-arrow-left"></i> Kembali ke Katalog
                </a>
              </div>
            </div>
          </div>
        </div>
      @endif
    </div>
  </section><!-- End Detail Menu Section -->
</main><!-- End #main -->

@include('home.layouts.footer')

<style>
.gallery-wrap {
    position: relative;
    overflow: hidden;
    border-radius: 10px;
    box-shadow: 0 4px 8px rgba(0,0,0,0.1);
    transition: transform 0.3s ease;
}

.gallery-wrap:hover {
    transform: translateY(-5px);
}

.gallery-info {
    position: absolute;
    bottom: 0;
    left: 0;
    right: 0;
    background: linear-gradient(transparent, rgba(0,0,0,0.8));
    color: white;
    padding: 20px;
    opacity: 0;
    transition: opacity 0.3s ease;
}

.gallery-wrap:hover .gallery-info {
    opacity: 1;
}

.gallery-links a {
    display: inline-block;
    margin-right: 10px;
    color: white;
    background: rgba(255,255,255,0.2);
    padding: 10px;
    border-radius: 50%;
    transition: all 0.3s ease;
}

.gallery-links a:hover {
    background: rgba(255,255,255,0.4);
    transform: scale(1.1);
}

.card {
    border: none;
    border-radius: 10px;
    overflow: hidden;
}

.card:hover {
    transform: translateY(-2px);
    transition: transform 0.3s ease;
}

.section-title {
    text-align: center;
    margin-bottom: 30px;
}

.section-title h2 {
    font-size: 2.5rem;
    font-weight: bold;
    color: #333;
    margin-bottom: 20px;
}

.section-title h3 {
    font-size: 2rem;
    font-weight: bold;
    color: #333;
    margin-bottom: 15px;
}

.btn {
    border-radius: 25px;
    padding: 10px 20px;
    font-weight: 600;
    transition: all 0.3s ease;
}

.btn:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 8px rgba(0,0,0,0.2);
}

.badge {
    padding: 8px 12px;
    border-radius: 20px;
    font-size: 0.8rem;
}
</style>
