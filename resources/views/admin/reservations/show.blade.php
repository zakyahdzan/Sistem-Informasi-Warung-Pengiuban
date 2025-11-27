@extends('admin.layouts.main')

@section('content')
<div class="header bg-primary pb-6">
    <div class="container-fluid">
        <div class="header-body">
            <div class="row align-items-center py-4">
                <div class="col-lg-6 col-7">
                    <h6 class="h2 text-white d-inline-block mb-0">Detail Reservasi</h6>
                    <nav aria-label="breadcrumb" class="d-none d-md-inline-block ml-md-4">
                        <ol class="breadcrumb breadcrumb-links breadcrumb-dark">
                            <li class="breadcrumb-item">
                                <a href="{{ route('admin') }}"><i class="fas fa-home"></i></a>
                            </li>
                            <li class="breadcrumb-item">
                                <a href="{{ route('reservations.index') }}">Reservasi</a>
                            </li>
                            <li class="breadcrumb-item active">{{ $reservation->kode_invoice }}</li>
                        </ol>
                    </nav>
                </div>
                <div class="col-lg-6 col-5 text-right">
                    <a href="{{ route('reservations.index') }}" class="btn btn-sm btn-neutral">
                        <i class="fas fa-arrow-left"></i> Kembali
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Page content -->
<div class="container-fluid mt--6">
    <!-- Success Alert -->
    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <span class="alert-icon"><i class="fas fa-check"></i></span>
            <span class="alert-text">{{ session('success') }}</span>
            <button type="button" class="close" data-dismiss="alert">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
    @endif

    @if (session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <span class="alert-icon"><i class="fas fa-exclamation-triangle"></i></span>
            <span class="alert-text">{{ session('error') }}</span>
            <button type="button" class="close" data-dismiss="alert">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
    @endif

    <div class="row">
        <!-- Left Column - Main Info -->
        <div class="col-xl-8">
            <!-- Reservation Details Card -->
            <div class="card shadow">
                <div class="card-header border-0">
                    <div class="row align-items-center">
                        <div class="col">
                            <h3 class="mb-0">Informasi Reservasi</h3>
                        </div>
                        <div class="col text-right">
                            <!-- Status Badges -->
                            @if ($reservation->status == 'Menunggu')
                                <span class="badge badge-warning badge-lg">
                                    <i class="fas fa-clock"></i> Menunggu Konfirmasi
                                </span>
                            @elseif ($reservation->status == 'Diterima')
                                <span class="badge badge-success badge-lg">
                                    <i class="fas fa-check"></i> Diterima
                                </span>
                            @else
                                <span class="badge badge-danger badge-lg">
                                    <i class="fas fa-times"></i> Ditolak
                                </span>
                            @endif
                        </div>
                    </div>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-control-label">Kode Invoice</label>
                                <div class="input-group">
                                    <input type="text" class="form-control-plaintext font-weight-bold" 
                                           value="{{ $reservation->kode_invoice }}" readonly>
                                    <div class="input-group-append">
                                        <button class="btn btn-outline-primary btn-sm" 
                                                onclick="copyToClipboard('{{ $reservation->kode_invoice }}')">
                                            <i class="fas fa-copy"></i>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-control-label">Tanggal Pemesanan</label>
                                <p class="form-control-plaintext">{{ $reservation->created_at->format('d F Y, H:i') }} WIB</p>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-control-label">Nama Pemesan</label>
                                <p class="form-control-plaintext font-weight-bold">{{ $reservation->nama_pemesan }}</p>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-control-label">Nomor HP</label>
                                <div class="d-flex align-items-center">
                                    <p class="form-control-plaintext mb-0">{{ $reservation->no_hp }}</p>
                                    <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $reservation->no_hp) }}" 
                                       class="btn btn-success btn-sm ml-2" target="_blank">
                                        <i class="fab fa-whatsapp"></i> Chat
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-control-label">Tanggal Reservasi</label>
                                <p class="form-control-plaintext">
                                    <i class="fas fa-calendar text-primary"></i>
                                    {{ $reservation->tanggal_reservasi->format('d F Y') }}
                                </p>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-control-label">Jam Reservasi</label>
                                <p class="form-control-plaintext">
                                    <i class="fas fa-clock text-primary"></i>
                                    {{ $reservation->jam_reservasi }} WIB
                                </p>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-control-label">Meja</label>
                                <p class="form-control-plaintext">
                                    <i class="fas fa-chair text-primary"></i>
                                    Meja {{ $reservation->meja->nomor_meja ?? 'N/A' }} 
                                    (Kapasitas {{ $reservation->meja->kapasitas_meja ?? 'N/A' }} orang)
                                </p>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-control-label">Jumlah Tamu</label>
                                <p class="form-control-plaintext">
                                    <i class="fas fa-users text-primary"></i>
                                    {{ $reservation->jumlah_orang }} orang
                                </p>
                            </div>
                        </div>
                    </div>

                    @if ($reservation->catatan)
                        <div class="form-group">
                            <label class="form-control-label">Catatan Customer</label>
                            <div class="alert alert-info">
                                <i class="fas fa-comment"></i> {{ $reservation->catatan }}
                            </div>
                        </div>
                    @endif

                    @if ($reservation->catatan_admin)
                        <div class="form-group">
                            <label class="form-control-label">Catatan Admin</label>
                            <div class="alert alert-warning">
                                <i class="fas fa-user-shield"></i> {{ $reservation->catatan_admin }}
                            </div>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Menu Orders Card -->
            <div class="card shadow mt-4">
                <div class="card-header border-0">
                    <h3 class="mb-0">Menu Pesanan</h3>
                </div>
                <div class="card-body">
                    @if($reservation->menus->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-flush align-items-center">
                                <thead class="thead-light">
                                    <tr>
                                        <th>Menu</th>
                                        <th>Kategori</th>
                                        <th class="text-center">Jumlah</th>
                                        <th class="text-right">Harga Satuan</th>
                                        <th class="text-right">Subtotal</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($reservation->menus as $menu)
                                        <tr>
                                            <td>
                                                <div class="media align-items-center">
                                                    <div class="media-body">
                                                        <span class="mb-0 text-sm font-weight-bold">{{ $menu->nama_menu }}</span>
                                                        @if($menu->detail_menu)
                                                            <br><small class="text-muted">{{ Str::limit($menu->detail_menu, 50) }}</small>
                                                        @endif
                                                    </div>
                                                </div>
                                            </td>
                                            <td>
                                                <span class="badge badge-primary">{{ $menu->kategori }}</span>
                                            </td>
                                            <td class="text-center">
                                                <span class="badge badge-pill badge-info">{{ $menu->pivot->jumlah }}x</span>
                                            </td>
                                            <td class="text-right">
                                                Rp {{ number_format($menu->pivot->harga_saat_pesan, 0, ',', '.') }}
                                            </td>
                                            <td class="text-right font-weight-bold">
                                                Rp {{ number_format($menu->pivot->jumlah * $menu->pivot->harga_saat_pesan, 0, ',', '.') }}
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                                <tfoot class="bg-light">
                                    <tr>
                                        <th colspan="4" class="text-right">Total Pesanan:</th>
                                        <th class="text-right text-primary">
                                            Rp {{ number_format($reservation->total_pembayaran, 0, ',', '.') }}
                                        </th>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>
                    @else
                        <div class="text-center py-4">
                            <i class="fas fa-utensils fa-3x text-muted mb-3"></i>
                            <h4 class="text-muted">Tidak ada menu dipesan</h4>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- Right Column - Status & Actions -->
        <div class="col-xl-4">
            <!-- Payment Status Card -->
            <div class="card shadow">
                <div class="card-header border-0">
                    <h3 class="mb-0">Status Pembayaran</h3>
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        @if ($reservation->status_pembayaran == 'belum bayar')
                            <span class="badge badge-danger badge-lg">
                                <i class="fas fa-exclamation-triangle"></i> Belum Bayar DP
                            </span>
                        @elseif ($reservation->status_pembayaran == 'dp')
                            <span class="badge badge-info badge-lg">
                                <i class="fas fa-credit-card"></i> DP Sudah Dibayar
                            </span>
                        @else
                            <span class="badge badge-success badge-lg">
                                <i class="fas fa-check-double"></i> Lunas
                            </span>
                        @endif
                    </div>

                    <!-- Payment Summary -->
                    <div class="payment-summary">
                        <div class="d-flex justify-content-between mb-2">
                            <span>Total Pembayaran:</span>
                            <strong class="text-primary">Rp {{ number_format($reservation->total_pembayaran, 0, ',', '.') }}</strong>
                        </div>
                        <div class="d-flex justify-content-between mb-2">
                            <span>Down Payment (50%):</span>
                            <strong class="text-success">Rp {{ number_format($reservation->jumlah_dp ?? ($reservation->total_pembayaran * 0.5), 0, ',', '.') }}</strong>
                        </div>
                        <div class="d-flex justify-content-between mb-3">
                            <span>Sisa Pembayaran:</span>
                            <span class="text-info">Rp {{ number_format(($reservation->total_pembayaran - ($reservation->jumlah_dp ?? ($reservation->total_pembayaran * 0.5))), 0, ',', '.') }}</span>
                        </div>
                        <hr>
                        <small class="text-muted">
                            <i class="fas fa-info-circle"></i> Sisa pembayaran dilakukan di tempat
                        </small>
                    </div>

                    <!-- Payment Proof -->
                    @if ($reservation->bukti_pembayaran)
                        <div class="mt-4">
                            <h6>Bukti Pembayaran:</h6>
                            <div class="text-center">
                                <img src="{{ Storage::url($reservation->bukti_pembayaran) }}" 
                                     alt="Bukti Pembayaran" 
                                     class="img-thumbnail mb-3" 
                                     style="max-width: 200px; cursor: pointer;"
                                     onclick="showLargeImage('{{ Storage::url($reservation->bukti_pembayaran) }}')">
                                <br>
                                <a href="{{ Storage::url($reservation->bukti_pembayaran) }}" 
                                   class="btn btn-sm btn-outline-primary" target="_blank">
                                    <i class="fas fa-external-link-alt"></i> Lihat Full Size
                                </a>
                                <a href="{{ Storage::url($reservation->bukti_pembayaran) }}" 
                                   class="btn btn-sm btn-outline-success" download>
                                    <i class="fas fa-download"></i> Download
                                </a>
                            </div>
                            
                            @if($reservation->catatan_pembayaran)
                                <div class="mt-3">
                                    <small class="text-muted">
                                        <strong>Catatan Customer:</strong><br>
                                        {{ $reservation->catatan_pembayaran }}
                                    </small>
                                </div>
                            @endif
                        </div>
                    @else
                        <div class="mt-4 text-center">
                            <i class="fas fa-image fa-2x text-muted mb-2"></i>
                            <p class="text-muted">Bukti pembayaran belum diupload</p>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Action Buttons Card -->
            <div class="card shadow mt-4">
                <div class="card-header border-0">
                    <h3 class="mb-0">Aksi</h3>
                </div>
                <div class="card-body">
                    <!-- Status Update -->
                    @if ($reservation->status == 'Menunggu')
                        <div class="mb-3">
                            <label class="form-control-label">Update Status Reservasi:</label>
                            <div class="btn-group d-flex" role="group">
                                <button type="button" class="btn btn-success" 
                                        onclick="updateStatus('{{ $reservation->id }}', 'Diterima')">
                                    <i class="fas fa-check"></i> Terima
                                </button>
                                <button type="button" class="btn btn-danger" 
                                        onclick="updateStatus('{{ $reservation->id }}', 'Ditolak')">
                                    <i class="fas fa-times"></i> Tolak
                                </button>
                            </div>
                        </div>
                    @endif

                    <!-- Payment Verification -->
                    @if ($reservation->bukti_pembayaran && in_array($reservation->status_pembayaran, ['belum bayar', 'dp']))
                        <div class="mb-3">
                            <label class="form-control-label">Verifikasi Pembayaran:</label>
                            <button type="button" class="btn btn-info btn-block" 
                                    data-toggle="modal" data-target="#verifyPaymentModal">
                                <i class="fas fa-check-circle"></i> Verifikasi Pembayaran
                            </button>
                        </div>
                    @endif

                    <!-- Other Actions -->
                    <div class="mb-3">
                        <label class="form-control-label">Aksi Lainnya:</label>
                        <div class="d-grid gap-2">
                            <!-- Send WhatsApp -->
                            <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $reservation->no_hp) }}?text=Halo {{ $reservation->nama_pemesan }}, reservasi Anda dengan kode {{ $reservation->kode_invoice }} telah {{ strtolower($reservation->status) }}." 
                               class="btn btn-outline-success btn-sm mb-2" target="_blank">
                                <i class="fab fa-whatsapp"></i> Kirim WhatsApp
                            </a>
                            
                            <!-- Delete Reservation -->
                            <button type="button" class="btn btn-outline-danger btn-sm" 
                                    onclick="deleteReservation('{{ $reservation->id }}')">
                                <i class="fas fa-trash"></i> Hapus Reservasi
                            </button>
                        </div>
                    </div>

                    <!-- Verification History (if exists) -->
                    @if ($reservation->verified_at)
                        <div class="mt-4 pt-3 border-top">
                            <h6 class="text-muted">Riwayat Verifikasi:</h6>
                            <small class="text-muted">
                                <i class="fas fa-check-circle text-success"></i>
                                Diverifikasi pada {{ $reservation->verified_at->format('d/m/Y H:i') }}
                                @if ($reservation->verified_by)
                                    <br>oleh Admin ID: {{ $reservation->verified_by }}
                                @endif
                            </small>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Payment Verification Modal -->
<div class="modal fade" id="verifyPaymentModal" tabindex="-1" role="dialog">
    <div class="modal-dialog" role="document">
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
                    <div class="row mb-3">
                        <div class="col-6">
                            <img src="{{ Storage::url($reservation->bukti_pembayaran ?? '') }}" 
                                 alt="Bukti Pembayaran" class="img-fluid rounded">
                        </div>
                        <div class="col-6">
                            <h6>Info Pembayaran:</h6>
                            <p><strong>Total:</strong> Rp {{ number_format($reservation->total_pembayaran, 0, ',', '.') }}</p>
                            <p><strong>DP Expected:</strong> Rp {{ number_format($reservation->total_pembayaran * 0.5, 0, ',', '.') }}</p>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label>Status Pembayaran</label>
                        <select class="form-control" name="status_pembayaran" required>
                            <option value="dp">✅ DP Verified - Pembayaran Valid</option>
                            <option value="belum bayar">❌ Reject - Bukti Tidak Valid/DP Kurang</option>
                            <option value="lunas">💰 Lunas - Sudah Bayar Penuh</option>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label>Jumlah DP yang Diverifikasi</label>
                        <input type="number" class="form-control" name="jumlah_dp_verified" 
                               placeholder="Kosongkan jika sesuai perhitungan (50%)"
                               value="{{ $reservation->total_pembayaran * 0.5 }}">
                        <small class="form-text text-muted">Isi 0 jika pembayaran ditolak</small>
                    </div>
                    
                    <div class="form-group">
                        <label>Catatan Admin</label>
                        <textarea class="form-control" name="catatan_admin" rows="3" 
                                  placeholder="Catatan untuk customer atau internal..."></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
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
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Bukti Pembayaran</h5>
                <button type="button" class="close" data-dismiss="modal">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body text-center">
                <img id="largeImage" src="" alt="Bukti Pembayaran" class="img-fluid">
            </div>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script>
// Add CSRF token to meta tag
if (!document.querySelector('meta[name="csrf-token"]')) {
    const meta = document.createElement('meta');
    meta.name = 'csrf-token';
    meta.content = '{{ csrf_token() }}';
    document.head.appendChild(meta);
}

// Update reservation status
function updateStatus(reservationId, status) {
    const confirmMessage = status === 'Diterima' ? 
        'Apakah Anda yakin ingin menerima reservasi ini?' : 
        'Apakah Anda yakin ingin menolak reservasi ini?';
        
    if (confirm(confirmMessage)) {
        $.ajax({
            url: `/admin/reservations/${reservationId}/update-status`,
            method: 'PATCH',
            data: {
                status: status,
                _token: $('meta[name="csrf-token"]').attr('content')
            },
            success: function(response) {
                if (response.success) {
                    showNotification(response.message, 'success');
                    setTimeout(() => {
                        location.reload();
                    }, 1000);
                } else {
                    showNotification('Gagal mengubah status', 'error');
                }
            },
            error: function(xhr) {
                console.log('Error:', xhr);
                let errorMessage = 'Gagal mengubah status. Silakan coba lagi.';
                
                if (xhr.responseJSON && xhr.responseJSON.message) {
                    errorMessage = xhr.responseJSON.message;
                } else if (xhr.status === 404) {
                    errorMessage = 'Route tidak ditemukan. Periksa konfigurasi route.';
                } else if (xhr.status === 500) {
                    errorMessage = 'Server error. Periksa log aplikasi.';
                }
                
                showNotification(errorMessage, 'error');
            }
        });
    }
}

// Delete reservation
function deleteReservation(reservationId) {
    if (confirm('Apakah Anda yakin ingin menghapus reservasi ini? Data yang dihapus tidak dapat dikembalikan.')) {
        $.ajax({
            url: `/admin/reservations/${reservationId}`,
            method: 'DELETE',
            data: {
                _token: $('meta[name="csrf-token"]').attr('content')
            },
            success: function(response) {
                if (response.success) {
                    showNotification(response.message, 'success');
                    setTimeout(() => {
                        window.location.href = '{{ route("reservations.index") }}';
                    }, 1000);
                } else {
                    showNotification('Gagal menghapus reservasi', 'error');
                }
            },
            error: function(xhr) {
                showNotification('Gagal menghapus reservasi. Silakan coba lagi.', 'error');
            }
        });
    }
}

// Show large image
function showLargeImage(imageSrc) {
    $('#largeImage').attr('src', imageSrc);
    $('#imageModal').modal('show');
}

// Copy to clipboard
function copyToClipboard(text) {
    navigator.clipboard.writeText(text).then(function() {
        const button = event.target.closest('button');
        const originalHtml = button.innerHTML;
        button.innerHTML = '<i class="fas fa-check text-success"></i>';
        
        setTimeout(() => {
            button.innerHTML = originalHtml;
        }, 2000);
        
        showNotification('Kode invoice berhasil disalin!', 'success');
    });
}

// Show notification
function showNotification(message, type) {
    const alertClass = type === 'success' ? 'alert-success' : 'alert-danger';
    const iconClass = type === 'success' ? 'fa-check' : 'fa-exclamation-triangle';
    
    const notification = `
        <div class="alert ${alertClass} alert-dismissible fade show position-fixed" 
             style="top: 20px; right: 20px; z-index: 9999; min-width: 300px;">
            <span class="alert-icon"><i class="fas ${iconClass}"></i></span>
            <span class="alert-text">${message}</span>
            <button type="button" class="close" data-dismiss="alert">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
    `;
    
    $('body').append(notification);
    
    setTimeout(function() {
        $('.alert').fadeOut();
    }, 5000);
}

$(document).ready(function() {
    console.log('✅ Admin reservation detail page loaded');
    console.log('CSRF Token:', $('meta[name="csrf-token"]').attr('content'));
});
</script>
@endpush

@push('styles')
<style>
.payment-summary {
    background-color: rgba(0,0,0,0.02);
    padding: 1rem;
    border-radius: 0.375rem;
    border-left: 4px solid #007bff;
}

.badge-lg {
    font-size: 0.875rem;
    padding: 0.5rem 0.75rem;
}

.card:hover {
    transform: translateY(-2px);
    transition: transform 0.2s ease-in-out;
}

.alert {
    border-left: 4px solid;
}

.alert-success {
    border-left-color: #28a745;
}

.alert-danger {
    border-left-color: #dc3545;
}

.alert-info {
    border-left-color: #17a2b8;
}

.alert-warning {
    border-left-color: #ffc107;
}

@media (max-width: 768px) {
    .btn-group {
        flex-direction: column;
    }
    
    .btn-group .btn {
        margin-bottom: 0.25rem;
    }
}
</style>
@endpush