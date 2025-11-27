@extends('admin.layouts.main')

@section('title', 'Bukti Pembayaran - ' . $reservation->kode_invoice)

@section('content')
<div class="header bg-gradient-primary pb-6 pt-5 pt-md-8">
    <div class="container-fluid">
        <div class="header-body">
            <div class="row align-items-center py-4">
                <div class="col-lg-6 col-7">
                    <h6 class="h2 text-white d-inline-block mb-0">Bukti Pembayaran</h6>
                    <nav aria-label="breadcrumb" class="d-none d-md-inline-block ml-md-4">
                        <ol class="breadcrumb breadcrumb-links breadcrumb-dark">
                            <li class="breadcrumb-item">
                                <a href="{{ route('admin') }}"><i class="fas fa-home"></i></a>
                            </li>
                            <li class="breadcrumb-item">
                                <a href="{{ route('reservations.index') }}">Reservasi</a>
                            </li>
                            <li class="breadcrumb-item">
                                <a href="{{ route('reservations.show', $reservation->id) }}">{{ $reservation->kode_invoice }}</a>
                            </li>
                            <li class="breadcrumb-item active">Bukti Pembayaran</li>
                        </ol>
                    </nav>
                </div>
                <div class="col-lg-6 col-5 text-right">
                    <a href="{{ route('reservations.show', $reservation->id) }}" class="btn btn-sm btn-neutral">
                        <i class="fas fa-arrow-left"></i> Kembali ke Detail
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Page content -->
<div class="container-fluid mt--7">
    <div class="row justify-content-center">
        <div class="col-xl-10">
            <div class="card shadow">
                <div class="card-header border-0">
                    <div class="row align-items-center">
                        <div class="col">
                            <h3 class="mb-0">Bukti Pembayaran</h3>
                            <p class="text-muted mb-0">Invoice: {{ $reservation->kode_invoice }} - {{ $reservation->nama_pemesan }}</p>
                        </div>
                        <div class="col text-right">
                            @if ($reservation->status_pembayaran == 'belum bayar')
                                <span class="badge badge-danger badge-lg">
                                    <i class="fas fa-exclamation-triangle"></i> Belum Diverifikasi
                                </span>
                            @elseif ($reservation->status_pembayaran == 'dp')
                                <span class="badge badge-info badge-lg">
                                    <i class="fas fa-check-circle"></i> DP Terverifikasi
                                </span>
                            @else
                                <span class="badge badge-success badge-lg">
                                    <i class="fas fa-check-double"></i> Lunas
                                </span>
                            @endif
                        </div>
                    </div>
                </div>
                
                <div class="card-body">
                    <div class="row">
                        <!-- Payment Info -->
                        <div class="col-md-4">
                            <div class="card border-primary">
                                <div class="card-header bg-primary text-white">
                                    <h5 class="mb-0"><i class="fas fa-info-circle"></i> Informasi Pembayaran</h5>
                                </div>
                                <div class="card-body">
                                    <div class="mb-3">
                                        <label class="text-muted">Total Pembayaran</label>
                                        <h4 class="text-primary">Rp {{ number_format($reservation->total_pembayaran, 0, ',', '.') }}</h4>
                                    </div>
                                    
                                    <div class="mb-3">
                                        <label class="text-muted">DP yang Diharapkan (50%)</label>
                                        <h5 class="text-success">Rp {{ number_format($reservation->total_pembayaran * 0.5, 0, ',', '.') }}</h5>
                                    </div>
                                    
                                    @if($reservation->jumlah_dp && $reservation->jumlah_dp != ($reservation->total_pembayaran * 0.5))
                                        <div class="mb-3">
                                            <label class="text-muted">DP yang Diverifikasi</label>
                                            <h5 class="text-info">Rp {{ number_format($reservation->jumlah_dp, 0, ',', '.') }}</h5>
                                        </div>
                                    @endif
                                    
                                    <div class="mb-3">
                                        <label class="text-muted">Sisa Pembayaran</label>
                                        <h5 class="text-warning">Rp {{ number_format(($reservation->total_pembayaran - ($reservation->jumlah_dp ?? ($reservation->total_pembayaran * 0.5))), 0, ',', '.') }}</h5>
                                    </div>
                                    
                                    <hr>
                                    
                                    <div class="mb-2">
                                        <strong>Tanggal Upload:</strong><br>
                                        <span class="text-muted">{{ $reservation->updated_at->format('d F Y, H:i') }} WIB</span>
                                    </div>
                                    
                                    @if($reservation->verified_at)
                                        <div class="mb-2">
                                            <strong>Tanggal Verifikasi:</strong><br>
                                            <span class="text-success">{{ $reservation->verified_at->format('d F Y, H:i') }} WIB</span>
                                        </div>
                                    @endif
                                    
                                    @if($reservation->catatan_pembayaran)
                                        <div class="mt-3">
                                            <strong>Catatan Customer:</strong>
                                            <div class="alert alert-info mt-2">
                                                {{ $reservation->catatan_pembayaran }}
                                            </div>
                                        </div>
                                    @endif
                                    
                                    @if($reservation->catatan_admin)
                                        <div class="mt-3">
                                            <strong>Catatan Admin:</strong>
                                            <div class="alert alert-warning mt-2">
                                                {{ $reservation->catatan_admin }}
                                            </div>
                                        </div>
                                    @endif
                                </div>
                            </div>
                            
                            <!-- Action Buttons -->
                            @if ($reservation->status_pembayaran == 'belum bayar')
                                <div class="card border-warning mt-4">
                                    <div class="card-header bg-warning text-dark">
                                        <h6 class="mb-0"><i class="fas fa-tools"></i> Aksi Verifikasi</h6>
                                    </div>
                                    <div class="card-body">
                                        <button type="button" class="btn btn-success btn-block mb-2" 
                                                data-toggle="modal" data-target="#verifyModal">
                                            <i class="fas fa-check-circle"></i> Verifikasi DP Valid
                                        </button>
                                        
                                        <button type="button" class="btn btn-info btn-block mb-2" 
                                                data-toggle="modal" data-target="#verifyModal">
                                            <i class="fas fa-money-check-alt"></i> Verifikasi Lunas
                                        </button>
                                        
                                        <button type="button" class="btn btn-danger btn-block" 
                                                data-toggle="modal" data-target="#verifyModal">
                                            <i class="fas fa-times-circle"></i> Tolak Pembayaran
                                        </button>
                                    </div>
                                </div>
                            @endif
                        </div>
                        
                        <!-- Payment Proof Image -->
                        <div class="col-md-8">
                            <div class="card">
                                <div class="card-header">
                                    <div class="row align-items-center">
                                        <div class="col">
                                            <h5 class="mb-0"><i class="fas fa-image"></i> Bukti Transfer</h5>
                                        </div>
                                        <div class="col text-right">
                                            <a href="{{ Storage::url($reservation->bukti_pembayaran) }}" 
                                               class="btn btn-sm btn-outline-primary" target="_blank">
                                                <i class="fas fa-external-link-alt"></i> Buka di Tab Baru
                                            </a>
                                            <a href="{{ Storage::url($reservation->bukti_pembayaran) }}" 
                                               class="btn btn-sm btn-outline-success" download>
                                                <i class="fas fa-download"></i> Download
                                            </a>
                                        </div>
                                    </div>
                                </div>
                                <div class="card-body text-center p-0">
                                    <div class="image-container" style="position: relative; overflow: hidden;">
                                        <img src="{{ Storage::url($reservation->bukti_pembayaran) }}" 
                                             alt="Bukti Pembayaran" 
                                             class="img-fluid rounded"
                                             style="max-height: 70vh; width: auto; cursor: zoom-in;"
                                             onclick="openImageModal('{{ Storage::url($reservation->bukti_pembayaran) }}')">
                                        
                                        <!-- Image overlay dengan info -->
                                        <div class="image-overlay" style="position: absolute; bottom: 0; left: 0; right: 0; background: linear-gradient(transparent, rgba(0,0,0,0.7)); color: white; padding: 20px; text-align: left;">
                                            <p class="mb-1"><strong>{{ $reservation->kode_invoice }}</strong></p>
                                            <p class="mb-0"><small>Klik gambar untuk memperbesar</small></p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Image Analysis Tools -->
                            <div class="card mt-3">
                                <div class="card-header">
                                    <h6 class="mb-0"><i class="fas fa-search"></i> Tools Analisis</h6>
                                </div>
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-md-6">
                                            <button type="button" class="btn btn-outline-info btn-sm btn-block mb-2" 
                                                    onclick="enhanceImage()">
                                                <i class="fas fa-adjust"></i> Enhance Brightness
                                            </button>
                                            <button type="button" class="btn btn-outline-secondary btn-sm btn-block" 
                                                    onclick="resetImage()">
                                                <i class="fas fa-undo"></i> Reset Image
                                            </button>
                                        </div>
                                        <div class="col-md-6">
                                            <button type="button" class="btn btn-outline-warning btn-sm btn-block mb-2" 
                                                    onclick="rotateImage()">
                                                <i class="fas fa-sync-alt"></i> Rotate 90°
                                            </button>
                                            <button type="button" class="btn btn-outline-primary btn-sm btn-block" 
                                                    onclick="toggleFullscreen()">
                                                <i class="fas fa-expand"></i> Fullscreen
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Payment Verification Modal -->
<div class="modal fade" id="verifyModal" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <form method="POST" action="{{ route('reservations.verify-payment', $reservation->id) }}">
                @csrf
                @method('PATCH')
                <div class="modal-header">
                    <h5 class="modal-title">Verifikasi Pembayaran</h5>
                    <button type="button" class="close" data-dismiss="modal">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-6">
                            <img src="{{ Storage::url($reservation->bukti_pembayaran) }}" 
                                 alt="Bukti Pembayaran" 
                                 class="img-fluid rounded shadow">
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label><strong>Status Pembayaran</strong></label>
                                <select class="form-control" name="status_pembayaran" required>
                                    <option value="">-- Pilih Status --</option>
                                    <option value="dp">✅ DP Valid - Terverifikasi</option>
                                    <option value="lunas">💰 Lunas - Sudah Bayar Penuh</option>
                                    <option value="belum bayar">❌ Tolak - Bukti Tidak Valid</option>
                                </select>
                            </div>
                            
                            <div class="form-group">
                                <label><strong>Jumlah yang Diverifikasi</strong></label>
                                <div class="input-group">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text">Rp</span>
                                    </div>
                                    <input type="number" class="form-control" name="jumlah_dp_verified" 
                                           placeholder="Kosongkan jika sesuai perhitungan otomatis"
                                           value="{{ $reservation->total_pembayaran * 0.5 }}">
                                </div>
                                <small class="form-text text-muted">Kosongkan untuk menggunakan perhitungan otomatis (50%)</small>
                            </div>
                            
                            <div class="form-group">
                                <label><strong>Catatan Admin</strong></label>
                                <textarea class="form-control" name="catatan_admin" rows="4" 
                                          placeholder="Catatan untuk customer atau internal..."></textarea>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">
                        <i class="fas fa-times"></i> Batal
                    </button>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-check"></i> Verifikasi Pembayaran
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Large Image Modal -->
<div class="modal fade" id="imageModal" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-xl" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Bukti Pembayaran - {{ $reservation->kode_invoice }}</h5>
                <button type="button" class="close" data-dismiss="modal">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body text-center p-0">
                <img id="modalImage" src="" alt="Bukti Pembayaran" class="img-fluid" style="max-height: 80vh;">
            </div>
            <div class="modal-footer">
                <a id="modalDownloadLink" href="" download class="btn btn-success">
                    <i class="fas fa-download"></i> Download
                </a>
                <button type="button" class="btn btn-secondary" data-dismiss="modal">
                    <i class="fas fa-times"></i> Tutup
                </button>
            </div>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script>
let currentRotation = 0;
let currentBrightness = 1;

// Open image modal
function openImageModal(imageSrc) {
    $('#modalImage').attr('src', imageSrc);
    $('#modalDownloadLink').attr('href', imageSrc);
    $('#imageModal').modal('show');
}

// Enhance image brightness
function enhanceImage() {
    const img = document.querySelector('.image-container img');
    currentBrightness = currentBrightness === 1 ? 1.5 : 1;
    updateImageFilter(img);
}

// Rotate image
function rotateImage() {
    const img = document.querySelector('.image-container img');
    currentRotation = (currentRotation + 90) % 360;
    updateImageFilter(img);
}

// Reset image
function resetImage() {
    const img = document.querySelector('.image-container img');
    currentRotation = 0;
    currentBrightness = 1;
    updateImageFilter(img);
}

// Update image filter
function updateImageFilter(img) {
    img.style.transform = `rotate(${currentRotation}deg)`;
    img.style.filter = `brightness(${currentBrightness})`;
    img.style.transition = 'all 0.3s ease';
}

// Toggle fullscreen
function toggleFullscreen() {
    const container = document.querySelector('.image-container');
    
    if (!document.fullscreenElement) {
        container.requestFullscreen().catch(err => {
            console.log('Error attempting to enable fullscreen:', err);
        });
    } else {
        document.exitFullscreen();
    }
}

// Keyboard shortcuts
document.addEventListener('keydown', function(e) {
    if (e.key === 'r' || e.key === 'R') {
        rotateImage();
    } else if (e.key === 'b' || e.key === 'B') {
        enhanceImage();
    } else if (e.key === 'Escape') {
        resetImage();
        if (document.fullscreenElement) {
            document.exitFullscreen();
        }
    } else if (e.key === 'f' || e.key === 'F') {
        toggleFullscreen();
    }
});

// Show notification
function showNotification(message, type = 'info') {
    const alertClass = {
        'success': 'alert-success',
        'error': 'alert-danger',
        'warning': 'alert-warning', 
        'info': 'alert-info'
    };
    
    const notification = $(`
        <div class="alert ${alertClass[type]} alert-dismissible fade show" 
             style="position: fixed; top: 20px; right: 20px; z-index: 9999; min-width: 350px;">
            <span class="alert-text">${message}</span>
            <button type="button" class="close" data-dismiss="alert">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
    `);
    
    $('body').append(notification);
    
    setTimeout(function() {
        notification.fadeOut(500, function() {
            $(this).remove();
        });
    }, 5000);
}

// Auto-refresh untuk real-time updates
setInterval(function() {
    // Check for status updates
    $.ajax({
        url: `{{ route('reservations.get-status', $reservation->id) }}`,
        method: 'GET',
        success: function(data) {
            if (data.success && data.data.status_pembayaran !== '{{ $reservation->status_pembayaran }}') {
                showNotification('Status pembayaran telah diperbarui!', 'info');
                setTimeout(() => {
                    location.reload();
                }, 2000);
            }
        }
    });
}, 30000); // Check every 30 seconds
</script>
@endpush

@push('styles')
<style>
.image-container {
    position: relative;
    background: #f8f9fa;
    border-radius: 8px;
    overflow: hidden;
}

.image-container img {
    transition: all 0.3s ease;
    max-width: 100%;
    height: auto;
}

.image-container:hover .image-overlay {
    opacity: 1;
}

.image-overlay {
    transition: opacity 0.3s ease;
    opacity: 0;
}

.card {
    transition: transform 0.2s ease-in-out;
}

.card:hover {
    transform: translateY(-2px);
}

.badge-lg {
    font-size: 0.875rem;
    padding: 0.5rem 0.75rem;
}

.btn-block {
    transition: all 0.2s ease;
}

.btn-block:hover {
    transform: translateY(-1px);
}

@media (max-width: 768px) {
    .image-container img {
        max-height: 50vh;
    }
}

/* Fullscreen styles */
.image-container:fullscreen {
    background: black;
    display: flex;
    align-items: center;
    justify-content: center;
}

.image-container:fullscreen img {
    max-height: 100vh;
    max-width: 100vw;
}
</style>
@endpush