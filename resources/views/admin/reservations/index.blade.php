@extends('admin.layouts.main')

@section('title', 'Manajemen Reservasi')

@section('content')
<div class="header bg-gradient-primary pb-8 pt-5 pt-md-8">
    <div class="container-fluid">
        <div class="header-body">
            <!-- Card stats -->
            <div class="row">
                <div class="col-xl-3 col-lg-6">
                    <div class="card card-stats mb-4 mb-xl-0">
                        <div class="card-body">
                            <div class="row">
                                <div class="col">
                                    <h5 class="card-title text-uppercase text-muted mb-0">Total Reservasi</h5>
                                    <span class="h2 font-weight-bold mb-0">{{ $stats['total_reservations'] }}</span>
                                </div>
                                <div class="col-auto">
                                    <div class="icon icon-shape bg-info text-white rounded-circle shadow">
                                        <i class="fas fa-calendar-alt"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-xl-3 col-lg-6">
                    <div class="card card-stats mb-4 mb-xl-0">
                        <div class="card-body">
                            <div class="row">
                                <div class="col">
                                    <h5 class="card-title text-uppercase text-muted mb-0">Menunggu Konfirmasi</h5>
                                    <span class="h2 font-weight-bold mb-0">{{ $stats['pending_reservations'] }}</span>
                                </div>
                                <div class="col-auto">
                                    <div class="icon icon-shape bg-warning text-white rounded-circle shadow">
                                        <i class="fas fa-clock"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-xl-3 col-lg-6">
                    <div class="card card-stats mb-4 mb-xl-0">
                        <div class="card-body">
                            <div class="row">
                                <div class="col">
                                    <h5 class="card-title text-uppercase text-muted mb-0">Belum Bayar DP</h5>
                                    <span class="h2 font-weight-bold mb-0">{{ $stats['pending_payments'] }}</span>
                                </div>
                                <div class="col-auto">
                                    <div class="icon icon-shape bg-danger text-white rounded-circle shadow">
                                        <i class="fas fa-exclamation-triangle"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-xl-3 col-lg-6">
                    <div class="card card-stats mb-4 mb-xl-0">
                        <div class="card-body">
                            <div class="row">
                                <div class="col">
                                    <h5 class="card-title text-uppercase text-muted mb-0">Revenue Hari Ini</h5>
                                    <span class="h2 font-weight-bold mb-0">Rp {{ number_format($stats['total_revenue_today'], 0, ',', '.') }}</span>
                                </div>
                                <div class="col-auto">
                                    <div class="icon icon-shape bg-success text-white rounded-circle shadow">
                                        <i class="fas fa-money-bill-wave"></i>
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

<!-- Page content -->
<div class="container-fluid mt--7">
    <div class="row">
        <div class="col">
            <div class="card shadow">
                <!-- Card header -->
                <div class="card-header border-0">
                    <div class="row align-items-center">
                        <div class="col">
                            <h3 class="mb-0">Manajemen Reservasi</h3>
                        </div>
                        <div class="col text-right">
                            <div class="btn-group" role="group">
                                <button type="button" class="btn btn-sm btn-outline-primary" data-toggle="modal" data-target="#filterModal">
                                    <i class="fas fa-filter"></i> Filter
                                </button>
                                <button type="button" class="btn btn-sm btn-outline-success" onclick="exportData()">
                                    <i class="fas fa-download"></i> Export
                                </button>
                                <button type="button" class="btn btn-sm btn-primary" onclick="refreshData()">
                                    <i class="fas fa-sync"></i> Refresh
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Alerts -->
                @if (session('success'))
                    <div class="alert alert-success alert-dismissible fade show mx-4" role="alert">
                        <span class="alert-icon"><i class="fas fa-check"></i></span>
                        <span class="alert-text">{{ session('success') }}</span>
                        <button type="button" class="close" data-dismiss="alert">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                @endif

                @if (session('error'))
                    <div class="alert alert-danger alert-dismissible fade show mx-4" role="alert">
                        <span class="alert-icon"><i class="fas fa-exclamation-triangle"></i></span>
                        <span class="alert-text">{{ session('error') }}</span>
                        <button type="button" class="close" data-dismiss="alert">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                @endif

                <!-- Quick Filters -->
                <div class="card-body pt-0">
                    <div class="row mb-3">
                        <div class="col-md-12">
                            <div class="btn-group btn-group-sm d-flex flex-wrap" role="group">
                                <a href="{{ route('reservations.index') }}" class="btn {{ !request('status') ? 'btn-primary' : 'btn-outline-primary' }}">
                                    Semua ({{ $stats['total_reservations'] }})
                                </a>
                                <a href="{{ route('reservations.index', ['status' => 'Menunggu']) }}" class="btn {{ request('status') == 'Menunggu' ? 'btn-warning' : 'btn-outline-warning' }}">
                                    Menunggu ({{ $stats['pending_reservations'] }})
                                </a>
                                <a href="{{ route('reservations.index', ['status' => 'Diterima']) }}" class="btn {{ request('status') == 'Diterima' ? 'btn-success' : 'btn-outline-success' }}">
                                    Diterima ({{ $stats['confirmed_reservations'] }})
                                </a>
                                <a href="{{ route('reservations.index', ['status_pembayaran' => 'belum bayar']) }}" class="btn {{ request('status_pembayaran') == 'belum bayar' ? 'btn-danger' : 'btn-outline-danger' }}">
                                    Belum Bayar ({{ $stats['pending_payments'] }})
                                </a>
                            </div>
                        </div>
                    </div>

                    <!-- Search Bar -->
                    <div class="row mb-4">
                        <div class="col-md-6">
                            <form method="GET" action="{{ route('reservations.index') }}">
                                <div class="input-group">
                                    <input type="text" class="form-control" name="search" 
                                           placeholder="Cari nama, invoice, atau no HP..." 
                                           value="{{ request('search') }}">
                                    <div class="input-group-append">
                                        <button class="btn btn-outline-primary" type="submit">
                                            <i class="fas fa-search"></i>
                                        </button>
                                    </div>
                                </div>
                            </form>
                        </div>
                        <div class="col-md-6">
                            <div class="text-right">
                                <small class="text-muted">
                                    Menampilkan {{ $reservations->firstItem() ?? 0 }} - {{ $reservations->lastItem() ?? 0 }} 
                                    dari {{ $reservations->total() }} reservasi
                                </small>
                            </div>
                        </div>
                    </div>

                    <!-- Bulk Actions -->
                    <div class="row mb-3" id="bulkActions" style="display: none;">
                        <div class="col-md-12">
                            <div class="alert alert-info">
                                <span id="selectedCount">0</span> reservasi dipilih
                                <div class="btn-group btn-group-sm ml-3" role="group">
                                    <button type="button" class="btn btn-success" onclick="bulkAction('confirm')">
                                        <i class="fas fa-check"></i> Konfirmasi
                                    </button>
                                    <button type="button" class="btn btn-warning" onclick="bulkAction('reject')">
                                        <i class="fas fa-times"></i> Tolak
                                    </button>
                                    <button type="button" class="btn btn-danger" onclick="bulkAction('delete')">
                                        <i class="fas fa-trash"></i> Hapus
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Table -->
                    <div class="table-responsive">
                        <table class="table table-flush align-items-center" id="reservationsTable">
                            <thead class="thead-light">
                                <tr>
                                    <th>
                                        <div class="custom-control custom-checkbox">
                                            <input type="checkbox" class="custom-control-input" id="selectAll">
                                            <label class="custom-control-label" for="selectAll"></label>
                                        </div>
                                    </th>
                                    <th>
                                        <a href="{{ route('reservations.index', array_merge(request()->query(), ['sort_by' => 'kode_invoice', 'sort_order' => request('sort_order') == 'asc' ? 'desc' : 'asc'])) }}" class="text-dark">
                                            Kode Invoice
                                            @if(request('sort_by') == 'kode_invoice')
                                                <i class="fas fa-sort-{{ request('sort_order') == 'asc' ? 'up' : 'down' }}"></i>
                                            @endif
                                        </a>
                                    </th>
                                    <th>Customer Info</th>
                                    <th>Reservasi</th>
                                    <th>
                                        <a href="{{ route('reservations.index', array_merge(request()->query(), ['sort_by' => 'total_pembayaran', 'sort_order' => request('sort_order') == 'asc' ? 'desc' : 'asc'])) }}" class="text-dark">
                                            Pembayaran
                                            @if(request('sort_by') == 'total_pembayaran')
                                                <i class="fas fa-sort-{{ request('sort_order') == 'asc' ? 'up' : 'down' }}"></i>
                                            @endif
                                        </a>
                                    </th>
                                    <th>Status</th>
                                    <th>Bukti Bayar</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($reservations as $reservation)
                                    <tr class="reservation-row" data-id="{{ $reservation->id }}">
                                        <td>
                                            <div class="custom-control custom-checkbox">
                                                <input type="checkbox" class="custom-control-input reservation-checkbox" 
                                                       id="check{{ $reservation->id }}" value="{{ $reservation->id }}">
                                                <label class="custom-control-label" for="check{{ $reservation->id }}"></label>
                                            </div>
                                        </td>
                                        <td>
                                            <div class="media align-items-center">
                                                <div class="media-body">
                                                    <span class="mb-0 text-sm font-weight-bold">{{ $reservation->kode_invoice }}</span>
                                                    <br><small class="text-muted">{{ $reservation->created_at->format('d/m/Y H:i') }}</small>
                                                </div>
                                            </div>
                                        </td>
                                        <td>
                                            <div>
                                                <span class="font-weight-bold">{{ $reservation->nama_pemesan }}</span>
                                                <br><small class="text-muted">{{ $reservation->no_hp }}</small>
                                            </div>
                                        </td>
                                        <td>
                                            <div>
                                                <span class="font-weight-bold">{{ $reservation->tanggal_reservasi->format('d M Y') }}</span>
                                                <br><small class="text-muted">{{ $reservation->jam_reservasi }} - Meja {{ $reservation->meja->nomor_meja ?? 'N/A' }}</small>
                                                @if($reservation->menus && $reservation->menus->count() > 0)
                                                    <br><small class="text-info">{{ $reservation->menus->count() }} item menu</small>
                                                @endif
                                            </div>
                                        </td>
                                        <td>
                                            <div>
                                                <span class="font-weight-bold">Rp {{ number_format($reservation->total_pembayaran, 0, ',', '.') }}</span>
                                                <br><small class="text-muted">DP: Rp {{ number_format($reservation->jumlah_dp ?? ($reservation->total_pembayaran * 0.5), 0, ',', '.') }}</small>
                                            </div>
                                        </td>
                                        <td>
                                            <div class="mb-1">
                                                @if ($reservation->status == 'Menunggu')
                                                    <span class="badge badge-warning">Menunggu</span>
                                                @elseif ($reservation->status == 'Diterima')
                                                    <span class="badge badge-success">Diterima</span>
                                                @else
                                                    <span class="badge badge-danger">Ditolak</span>
                                                @endif
                                            </div>
                                            <div>
                                                @if ($reservation->status_pembayaran == 'belum bayar')
                                                    <span class="badge badge-danger">Belum Bayar</span>
                                                @elseif ($reservation->status_pembayaran == 'dp')
                                                    <span class="badge badge-info">DP Paid</span>
                                                @else
                                                    <span class="badge badge-success">Lunas</span>
                                                @endif
                                            </div>
                                        </td>
                                        <td class="text-center">
                                            @if ($reservation->bukti_pembayaran)
                                                <button type="button" class="btn btn-sm btn-info" 
                                                        data-toggle="modal" data-target="#paymentModal" 
                                                        onclick="showPaymentProof('{{ Storage::url($reservation->bukti_pembayaran) }}', '{{ $reservation->kode_invoice }}')">
                                                    <i class="fas fa-image"></i> Lihat
                                                </button>
                                            @else
                                                <span class="text-muted">-</span>
                                            @endif
                                        </td>
                                        <td>
                                            <div class="dropdown">
                                                <a class="btn btn-sm btn-icon-only text-light" href="#" role="button" data-toggle="dropdown">
                                                    <i class="fas fa-ellipsis-v"></i>
                                                </a>
                                                <div class="dropdown-menu dropdown-menu-right dropdown-menu-arrow">
                                                    <a class="dropdown-item" href="{{ route('reservations.show', $reservation->id) }}">
                                                        <i class="fas fa-eye"></i> Detail
                                                    </a>
                                                    @if ($reservation->status == 'Menunggu')
                                                        <a class="dropdown-item" href="#" onclick="updateReservationStatus({{ $reservation->id }}, 'Diterima')">
                                                            <i class="fas fa-check text-success"></i> Terima
                                                        </a>
                                                        <a class="dropdown-item" href="#" onclick="updateReservationStatus({{ $reservation->id }}, 'Ditolak')">
                                                            <i class="fas fa-times text-danger"></i> Tolak
                                                        </a>
                                                    @endif
                                                    @if ($reservation->bukti_pembayaran && $reservation->status_pembayaran == 'belum bayar')
                                                        <a class="dropdown-item" href="#" 
                                                           data-toggle="modal" data-target="#verifyModal" 
                                                           onclick="showVerifyModal({{ $reservation->id }})">
                                                            <i class="fas fa-check-circle text-info"></i> Verifikasi Bayar
                                                        </a>
                                                    @endif
                                                    <div class="dropdown-divider"></div>
                                                    <a class="dropdown-item text-danger" href="#" 
                                                       onclick="deleteReservation({{ $reservation->id }})">
                                                        <i class="fas fa-trash"></i> Hapus
                                                    </a>
                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="8" class="text-center py-4">
                                            <div class="text-center">
                                                <i class="fas fa-calendar-times fa-3x text-muted mb-3"></i>
                                                <h4 class="text-muted">Tidak ada reservasi ditemukan</h4>
                                                <p class="text-muted">Belum ada reservasi yang masuk atau sesuai dengan filter yang dipilih.</p>
                                            </div>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <!-- Pagination -->
                    @if ($reservations->hasPages())
                        <div class="card-footer py-4">
                            <nav class="d-flex justify-content-end">
                                {{ $reservations->links('vendor.pagination.bootstrap-4') }}
                            </nav>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Payment Proof Modal -->
<div class="modal fade" id="paymentModal" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Bukti Pembayaran - <span id="invoiceCode"></span></h5>
                <button type="button" class="close" data-dismiss="modal">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body text-center">
                <img id="paymentImage" src="" alt="Bukti Pembayaran" class="img-fluid rounded shadow">
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Tutup</button>
                <a id="downloadLink" href="" download class="btn btn-primary">
                    <i class="fas fa-download"></i> Download
                </a>
            </div>
        </div>
    </div>
</div>

<!-- Payment Verification Modal -->
<div class="modal fade" id="verifyModal" tabindex="-1" role="dialog">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <form id="verifyForm" method="POST">
                @csrf
                @method('PATCH')
                <div class="modal-header">
                    <h5 class="modal-title">Verifikasi Pembayaran</h5>
                    <button type="button" class="close" data-dismiss="modal">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="form-group">
                        <label>Status Pembayaran</label>
                        <select class="form-control" name="status_pembayaran" required>
                            <option value="dp">DP Verified - Sudah Bayar</option>
                            <option value="belum bayar">Reject - Bukti Tidak Valid</option>
                            <option value="lunas">Lunas - Sudah Bayar Semua</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Jumlah DP yang Diverifikasi (Opsional)</label>
                        <input type="number" class="form-control" name="jumlah_dp_verified" 
                               placeholder="Kosongkan jika sesuai perhitungan otomatis">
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
                        <i class="fas fa-check"></i> Verifikasi
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Filter Modal -->
<div class="modal fade" id="filterModal" tabindex="-1" role="dialog">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <form method="GET" action="{{ route('reservations.index') }}">
                <div class="modal-header">
                    <h5 class="modal-title">Filter Reservasi</h5>
                    <button type="button" class="close" data-dismiss="modal">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Status Reservasi</label>
                                <select class="form-control" name="status">
                                    <option value="">Semua Status</option>
                                    <option value="Menunggu" {{ request('status') == 'Menunggu' ? 'selected' : '' }}>Menunggu</option>
                                    <option value="Diterima" {{ request('status') == 'Diterima' ? 'selected' : '' }}>Diterima</option>
                                    <option value="Ditolak" {{ request('status') == 'Ditolak' ? 'selected' : '' }}>Ditolak</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Status Pembayaran</label>
                                <select class="form-control" name="status_pembayaran">
                                    <option value="">Semua Pembayaran</option>
                                    <option value="belum bayar" {{ request('status_pembayaran') == 'belum bayar' ? 'selected' : '' }}>Belum Bayar</option>
                                    <option value="dp" {{ request('status_pembayaran') == 'dp' ? 'selected' : '' }}>DP Sudah Bayar</option>
                                    <option value="lunas" {{ request('status_pembayaran') == 'lunas' ? 'selected' : '' }}>Lunas</option>
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Tanggal Dari</label>
                                <input type="date" class="form-control" name="tanggal_dari" value="{{ request('tanggal_dari') }}">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Tanggal Sampai</label>
                                <input type="date" class="form-control" name="tanggal_sampai" value="{{ request('tanggal_sampai') }}">
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <a href="{{ route('reservations.index') }}" class="btn btn-secondary">Reset</a>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-filter"></i> Terapkan Filter
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script>
$(document).ready(function() {
    console.log('✅ Reservation index page loaded');
    
    // Auto-refresh every 30 seconds for new reservations
    setInterval(checkNewReservations, 30000);
    
    // Handle select all checkbox
    $('#selectAll').on('change', function() {
        $('.reservation-checkbox').prop('checked', this.checked);
        updateBulkActions();
    });
    
    // Handle individual checkboxes
    $('.reservation-checkbox').on('change', function() {
        updateBulkActions();
    });
});

// Show payment proof modal
function showPaymentProof(imageUrl, invoiceCode) {
    $('#paymentImage').attr('src', imageUrl);
    $('#invoiceCode').text(invoiceCode);
    $('#downloadLink').attr('href', imageUrl);
}

// Show verify payment modal
function showVerifyModal(reservationId) {
    $('#verifyForm').attr('action', `{{ url('/admin/reservations') }}/${reservationId}/verify-payment`);
}

// Update reservation status - KONSISTEN FUNCTION NAME
function updateReservationStatus(reservationId, status) {
    const confirmMessage = status === 'Diterima' ? 
        'Apakah Anda yakin ingin menerima reservasi ini?' : 
        'Apakah Anda yakin ingin menolak reservasi ini?';
        
    if (confirm(confirmMessage)) {
        showLoadingState(true);
        
        $.ajax({
            url: `{{ url('/admin/reservations') }}/${reservationId}/update-status`,
            method: 'PATCH',
            data: {
                status: status
            },
            success: function(response) {
                showLoadingState(false);
                
                if (response.success) {
                    showNotification(response.message, 'success');
                    
                    // Update UI dynamically
                    updateReservationRow(reservationId, status);
                    
                    // Reload after delay for full sync
                    setTimeout(() => {
                        location.reload();
                    }, 2000);
                } else {
                    showNotification('Gagal mengubah status: ' + response.message, 'error');
                }
            },
            error: function(xhr) {
                showLoadingState(false);
                console.error('AJAX Error:', xhr);
                
                let errorMessage = 'Gagal mengubah status. Silakan coba lagi.';
                
                if (xhr.responseJSON && xhr.responseJSON.message) {
                    errorMessage = xhr.responseJSON.message;
                } else if (xhr.status === 404) {
                    errorMessage = 'Reservasi tidak ditemukan atau route salah.';
                } else if (xhr.status === 500) {
                    errorMessage = 'Server error. Periksa log aplikasi.';
                } else if (xhr.status === 419) {
                    errorMessage = 'Session expired. Silakan refresh halaman.';
                }
                
                showNotification(errorMessage, 'error');
            }
        });
    }
}

// Update reservation row in UI
function updateReservationRow(reservationId, newStatus) {
    const row = $(`.reservation-row[data-id="${reservationId}"]`);
    const statusCell = row.find('td:nth-child(6) .mb-1');
    
    // Update status badge
    let badgeClass = 'badge ';
    let badgeText = '';
    
    switch(newStatus) {
        case 'Diterima':
            badgeClass += 'badge-success';
            badgeText = 'Diterima';
            break;
        case 'Ditolak':
            badgeClass += 'badge-danger';
            badgeText = 'Ditolak';
            break;
        default:
            badgeClass += 'badge-warning';
            badgeText = 'Menunggu';
    }
    
    statusCell.html(`<span class="${badgeClass}">${badgeText}</span>`);
    
    // Remove action buttons for accepted/rejected reservations
    if (newStatus !== 'Menunggu') {
        const actionCell = row.find('td:last-child .dropdown-menu');
        actionCell.find('.dropdown-item:contains("Terima"), .dropdown-item:contains("Tolak")').remove();
    }
}

// Delete reservation
function deleteReservation(reservationId) {
    if (confirm('Apakah Anda yakin ingin menghapus reservasi ini? Data yang dihapus tidak dapat dikembalikan.')) {
        showLoadingState(true);
        
        $.ajax({
            url: `{{ url('/admin/reservations') }}/${reservationId}`,
            method: 'DELETE',
            success: function(response) {
                showLoadingState(false);
                
                if (response.success) {
                    showNotification(response.message, 'success');
                    
                    // Remove row from table
                    $(`.reservation-row[data-id="${reservationId}"]`).fadeOut(500, function() {
                        $(this).remove();
                        updateStatsCounter();
                    });
                } else {
                    showNotification('Gagal menghapus reservasi', 'error');
                }
            },
            error: function(xhr) {
                showLoadingState(false);
                console.error('Delete Error:', xhr);
                showNotification('Gagal menghapus reservasi. Silakan coba lagi.', 'error');
            }
        });
    }
}

// Update bulk actions visibility
function updateBulkActions() {
    const checkedCount = $('.reservation-checkbox:checked').length;
    $('#selectedCount').text(checkedCount);
    
    if (checkedCount > 0) {
        $('#bulkActions').slideDown();
    } else {
        $('#bulkActions').slideUp();
    }
    
    // Update select all checkbox state
    const totalCheckboxes = $('.reservation-checkbox').length;
    const allChecked = checkedCount === totalCheckboxes && totalCheckboxes > 0;
    const someChecked = checkedCount > 0 && checkedCount < totalCheckboxes;
    
    $('#selectAll').prop('checked', allChecked);
    $('#selectAll').prop('indeterminate', someChecked);
}

// Handle bulk actions
function bulkAction(action) {
    const selectedIds = $('.reservation-checkbox:checked').map(function() {
        return this.value;
    }).get();
    
    if (selectedIds.length === 0) {
        showNotification('Pilih minimal 1 reservasi untuk melakukan aksi bulk.', 'warning');
        return;
    }
    
    let confirmMessage = '';
    let actionUrl = '{{ url("/admin/reservations/bulk-action") }}';
    
    switch(action) {
        case 'confirm':
            confirmMessage = `Konfirmasi ${selectedIds.length} reservasi yang dipilih?`;
            break;
        case 'reject':
            confirmMessage = `Tolak ${selectedIds.length} reservasi yang dipilih?`;
            break;
        case 'delete':
            confirmMessage = `Hapus ${selectedIds.length} reservasi yang dipilih? Data yang dihapus tidak dapat dikembalikan.`;
            break;
    }
    
    if (confirm(confirmMessage)) {
        showLoadingState(true);
        
        $.ajax({
            url: actionUrl,
            method: 'POST',
            data: {
                action: action,
                reservation_ids: selectedIds
            },
            success: function(response) {
                showLoadingState(false);
                
                if (response.success) {
                    showNotification(response.message, 'success');
                    setTimeout(() => {
                        location.reload();
                    }, 1500);
                } else {
                    showNotification('Gagal melakukan bulk action', 'error');
                }
            },
            error: function(xhr) {
                showLoadingState(false);
                console.error('Bulk Action Error:', xhr);
                showNotification('Gagal melakukan aksi bulk. Silakan coba lagi.', 'error');
            }
        });
    }
}

// Check for new reservations
function checkNewReservations() {
    $.ajax({
        url: '{{ url("/admin/reservations/new") }}',
        method: 'GET',
        success: function(data) {
            if (data.success && data.count > 0) {
                showNotification(`Ada ${data.count} reservasi baru!`, 'info');
                updateNotificationBadge(data.count);
            }
        },
        error: function(xhr) {
            console.log('Error checking new reservations:', xhr);
        }
    });
}

// Show notification with improved styling
function showNotification(message, type = 'info') {
    const iconMap = {
        'success': 'fa-check-circle',
        'error': 'fa-exclamation-circle', 
        'warning': 'fa-exclamation-triangle',
        'info': 'fa-info-circle'
    };
    
    const alertClass = {
        'success': 'alert-success',
        'error': 'alert-danger',
        'warning': 'alert-warning', 
        'info': 'alert-info'
    };
    
    const notification = $(`
        <div class="alert ${alertClass[type]} alert-dismissible fade show notification-toast" 
             style="position: fixed; top: 20px; right: 20px; z-index: 9999; min-width: 350px; max-width: 500px; box-shadow: 0 4px 6px rgba(0,0,0,0.1);">
            <span class="alert-icon"><i class="fas ${iconMap[type]}"></i></span>
            <span class="alert-text">${message}</span>
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
    `);
    
    $('body').append(notification);
    
    // Auto remove after 5 seconds
    setTimeout(function() {
        notification.fadeOut(500, function() {
            $(this).remove();
        });
    }, 5000);
}

// Show loading state
function showLoadingState(show) {
    if (show) {
        if (!$('#loadingOverlay').length) {
            $('body').append(`
                <div id="loadingOverlay" class="loading-overlay">
                    <div class="loading-spinner">
                        <div class="spinner-border text-primary" role="status">
                            <span class="sr-only">Loading...</span>
                        </div>
                        <div class="mt-2">Memproses...</div>
                    </div>
                </div>
            `);
        }
        $('#loadingOverlay').fadeIn();
    } else {
        $('#loadingOverlay').fadeOut(500, function() {
            $(this).remove();
        });
    }
}

// Update stats counter after actions
function updateStatsCounter() {
    const visibleRows = $('.reservation-row:visible').length;
    $('.pagination-info').text(`Menampilkan data yang tersisa: ${visibleRows} reservasi`);
}

// Update notification badge
function updateNotificationBadge(count) {
    if (!$('.notification-badge').length) {
        $('.navbar-nav').append(`
            <li class="nav-item">
                <span class="notification-badge badge badge-danger">${count}</span>
            </li>
        `);
    } else {
        $('.notification-badge').text(count).show();
    }
}

// Refresh data
function refreshData() {
    location.reload();
}

// Export data
function exportData() {
    window.open('/admin/reservations/export?' + window.location.search.substring(1), '_blank');
}

// Real-time updates using periodic check
setInterval(function() {
    // Check for status updates periodically
    $('.reservation-row').each(function() {
        const reservationId = $(this).data('id');
        checkReservationStatus(reservationId);
    });
}, 60000); // Check every minute

function checkReservationStatus(reservationId) {
    $.ajax({
        url: `{{ url('/admin/reservations') }}/${reservationId}/status`,
        method: 'GET',
        success: function(data) {
            if (data.success) {
                // Update row if status changed
                const row = $(`.reservation-row[data-id="${reservationId}"]`);
                const currentStatus = row.find('.badge').first().text().trim();
                
                if (currentStatus !== data.data.status) {
                    updateReservationRow(reservationId, data.data.status);
                }
            }
        },
        error: function(xhr) {
            // Silently handle errors for background checks
            console.log('Background check failed for reservation:', reservationId);
        }
    });
}
</script>
@endpush

@push('styles')
<style>
.card-stats {
    transition: transform 0.2s ease-in-out, box-shadow 0.2s ease-in-out;
}

.card-stats:hover {
    transform: translateY(-5px);
    box-shadow: 0 10px 20px rgba(0,0,0,0.1);
}

.reservation-row {
    transition: background-color 0.2s ease-in-out;
}

.reservation-row:hover {
    background-color: rgba(0,0,0,0.02);
}

.table th {
    border-top: none;
    font-weight: 600;
    text-transform: uppercase;
    font-size: 0.75rem;
    letter-spacing: 0.5px;
}

.badge {
    font-size: 0.75rem;
    padding: 0.375rem 0.75rem;
}

.dropdown-menu {
    box-shadow: 0 5px 15px rgba(0,0,0,0.1);
    border: none;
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

.modal-content {
    border: none;
    box-shadow: 0 15px 35px rgba(50,50,93,.1), 0 5px 15px rgba(0,0,0,.07);
}

.btn-group .btn {
    border-radius: 0.375rem;
    margin-right: 0.25rem;
}

.btn-group .btn:last-child {
    margin-right: 0;
}

.loading-overlay {
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: rgba(0,0,0,0.5);
    display: flex;
    justify-content: center;
    align-items: center;
    z-index: 9999;
}

.loading-spinner {
    background: white;
    padding: 2rem;
    border-radius: 0.5rem;
    text-align: center;
    box-shadow: 0 4px 6px rgba(0,0,0,0.1);
}

.notification-toast {
    animation: slideInRight 0.3s ease-in-out;
}

@keyframes slideInRight {
    from {
        transform: translateX(100%);
        opacity: 0;
    }
    to {
        transform: translateX(0);
        opacity: 1;
    }
}

@media (max-width: 768px) {
    .card-stats {
        margin-bottom: 1rem;
    }
    
    .btn-group {
        flex-direction: column;
    }
    
    .btn-group .btn {
        margin-bottom: 0.25rem;
        margin-right: 0;
    }
    
    .notification-toast {
        min-width: 300px;
        left: 10px;
        right: 10px;
        width: auto;
    }
}
</style>
@endpush