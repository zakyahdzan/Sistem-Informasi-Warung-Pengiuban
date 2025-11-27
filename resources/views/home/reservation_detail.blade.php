@include('home.layouts.header')

<main id="main">
    <!-- ======= Breadcrumbs ======= -->
    <section id="breadcrumbs" class="breadcrumbs">
        <div class="container">
            <div class="d-flex justify-content-between align-items-center">
                <h2>Cek Status Reservasi</h2>
                <ol>
                    <li><a href="{{ url('/') }}">Home</a></li>
                    <li>Cek Status Reservasi</li>
                </ol>
            </div>
        </div>
    </section>

    <!-- Search Section -->
    <section class="search-reservation py-5">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-8">
                    
                    <!-- Search Form -->
                    <div class="card shadow border-0 mb-4">
                        <div class="card-header bg-primary text-white">
                            <h5 class="mb-0"><i class="fas fa-search"></i> Cari Reservasi Anda</h5>
                        </div>
                        <div class="card-body">
                            @if ($errors->any())
                                <div class="alert alert-danger">
                                    @foreach ($errors->all() as $error)
                                        <i class="fas fa-exclamation-circle"></i> {{ $error }}
                                    @endforeach
                                </div>
                            @endif

                            <form action="{{ route('reservasi.search') }}" method="GET">
                                <div class="mb-3">
                                    <label for="kode_invoice" class="form-label">
                                        <i class="fas fa-barcode"></i> Masukkan Kode Invoice
                                    </label>
                                    <div class="input-group input-group-lg">
                                        <input type="text" class="form-control" id="kode_invoice" 
                                               name="kode_invoice" placeholder="Contoh: INV-ABC123XYZ" 
                                               value="{{ old('kode_invoice') }}" required>
                                        <button class="btn btn-primary" type="submit">
                                            <i class="fas fa-search"></i> Cari
                                        </button>
                                    </div>
                                    <div class="form-text">
                                        Masukkan kode invoice yang Anda terima setelah booking
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>

                    <!-- Reservation Details (if found) -->
                    @if(isset($reservation))
                    <div class="card shadow border-0 mb-4">
                        <div class="card-header bg-success text-white">
                            <h5 class="mb-0"><i class="fas fa-check-circle"></i> Detail Reservasi Ditemukan</h5>
                        </div>
                        <div class="card-body">
                            
                            <!-- Status Badge -->
                            <div class="row mb-4">
                                <div class="col-md-6">
                                    <h6>Status Reservasi:</h6>
                                    @if($reservation->status == 'Menunggu')
                                        <span class="badge bg-warning fs-6">
                                            <i class="fas fa-clock"></i> Menunggu Konfirmasi
                                        </span>
                                    @elseif($reservation->status == 'Diterima')
                                        <span class="badge bg-success fs-6">
                                            <i class="fas fa-check"></i> Diterima
                                        </span>
                                    @else
                                        <span class="badge bg-danger fs-6">
                                            <i class="fas fa-times"></i> Ditolak
                                        </span>
                                    @endif
                                </div>
                                <div class="col-md-6">
                                    <h6>Status Pembayaran:</h6>
                                    @if($reservation->status_pembayaran == 'belum bayar')
                                        <span class="badge bg-danger fs-6">
                                            <i class="fas fa-exclamation-triangle"></i> Belum Bayar DP
                                        </span>
                                    @elseif($reservation->status_pembayaran == 'dp')
                                        <span class="badge bg-info fs-6">
                                            <i class="fas fa-credit-card"></i> DP Sudah Dibayar
                                        </span>
                                    @else
                                        <span class="badge bg-success fs-6">
                                            <i class="fas fa-check-double"></i> Lunas
                                        </span>
                                    @endif
                                </div>
                            </div>

                            <!-- Reservation Info -->
                            <div class="row">
                                <div class="col-md-6">
                                    <h6 class="text-muted mb-3">Informasi Reservasi</h6>
                                    <table class="table table-borderless">
                                        <tr>
                                            <td><i class="fas fa-user text-primary"></i> Nama</td>
                                            <td>: {{ $reservation->nama_pemesan }}</td>
                                        </tr>
                                        <tr>
                                            <td><i class="fas fa-phone text-primary"></i> No. HP</td>
                                            <td>: {{ $reservation->no_hp }}</td>
                                        </tr>
                                        <tr>
                                            <td><i class="fas fa-calendar text-primary"></i> Tanggal</td>
                                            <td>: {{ $reservation->tanggal_reservasi->format('d F Y') }}</td>
                                        </tr>
                                        <tr>
                                            <td><i class="fas fa-clock text-primary"></i> Jam</td>
                                            <td>: {{ $reservation->jam_reservasi }} WIB</td>
                                        </tr>
                                        <tr>
                                            <td><i class="fas fa-chair text-primary"></i> Meja</td>
                                            <td>: {{ $reservation->meja->nomor_meja ?? 'N/A' }}</td>
                                        </tr>
                                    </table>
                                </div>
                                <div class="col-md-6">
                                    <h6 class="text-muted mb-3">Menu Pesanan</h6>
                                    @if($reservation->menus->count() > 0)
                                        <ul class="list-unstyled">
                                            @foreach($reservation->menus as $menu)
                                            <li class="mb-2">
                                                <strong>{{ $menu->nama_menu }}</strong><br>
                                                <small class="text-muted">
                                                    {{ $menu->pivot->jumlah }}x - 
                                                    Rp {{ number_format($menu->pivot->harga_saat_pesan, 0, ',', '.') }}
                                                </small>
                                            </li>
                                            @endforeach
                                        </ul>
                                    @else
                                        <p class="text-muted">Tidak ada menu</p>
                                    @endif
                                </div>
                            </div>

                            <!-- Payment Info -->
                            <div class="payment-info p-3 bg-light rounded mt-3">
                                <div class="d-flex justify-content-between mb-2">
                                    <span>Total Pembayaran:</span>
                                    <strong class="text-primary">Rp {{ number_format($reservation->total_pembayaran, 0, ',', '.') }}</strong>
                                </div>
                                <div class="d-flex justify-content-between mb-2">
                                    <span>Down Payment (50%):</span>
                                    <strong class="text-success">Rp {{ number_format($reservation->jumlah_dp ?? ($reservation->total_pembayaran * 0.5), 0, ',', '.') }}</strong>
                                </div>
                                <div class="d-flex justify-content-between">
                                    <span>Sisa Pembayaran:</span>
                                    <span class="text-info">Rp {{ number_format(($reservation->total_pembayaran - ($reservation->jumlah_dp ?? ($reservation->total_pembayaran * 0.5))), 0, ',', '.') }}</span>
                                </div>
                            </div>

                            <!-- Upload Section (if payment not uploaded) -->
                            @if($reservation->status_pembayaran == 'belum bayar')
                            <div class="mt-4">
                                <h6><i class="fas fa-upload text-warning"></i> Upload Bukti Pembayaran</h6>
                                <p class="text-muted">Silakan upload bukti transfer DP Anda</p>
                                
                                <form id="paymentProofForm" action="{{ route('reservasi.upload-bukti') }}" method="POST" enctype="multipart/form-data">
                                    @csrf
                                    <input type="hidden" name="kode_invoice" value="{{ $reservation->kode_invoice }}">
                                    
                                    <div class="row">
                                        <div class="col-md-8">
                                            <input type="file" class="form-control" name="bukti_pembayaran" 
                                                   accept="image/*" required>
                                        </div>
                                        <div class="col-md-4">
                                            <button type="submit" class="btn btn-success w-100">
                                                <i class="fas fa-upload"></i> Upload
                                            </button>
                                        </div>
                                    </div>
                                </form>
                            </div>
                            @endif

                            <!-- Payment Proof (if uploaded) -->
                            @if($reservation->bukti_pembayaran)
                            <div class="mt-4">
                                <h6><i class="fas fa-image text-success"></i> Bukti Pembayaran</h6>
                                <div class="text-center">
                                    <img src="{{ Storage::url($reservation->bukti_pembayaran) }}" 
                                         alt="Bukti Pembayaran" class="img-thumbnail" style="max-width: 300px;">
                                </div>
                            </div>
                            @endif

                            <!-- Notes -->
                            @if($reservation->catatan)
                            <div class="mt-3">
                                <h6><i class="fas fa-sticky-note text-info"></i> Catatan</h6>
                                <p class="text-muted">{{ $reservation->catatan }}</p>
                            </div>
                            @endif
                        </div>
                    </div>
                    @endif

                    <!-- Help Section -->
                    <div class="card shadow border-0">
                        <div class="card-header bg-info text-white">
                            <h5 class="mb-0"><i class="fas fa-question-circle"></i> Butuh Bantuan?</h5>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-6">
                                    <h6><i class="fas fa-whatsapp text-success"></i> WhatsApp</h6>
                                    <p class="mb-2">Hubungi kami via WhatsApp untuk bantuan cepat</p>
                                    <a href="https://wa.me/+6285962825173" class="btn btn-success btn-sm" target="_blank">
                                        <i class="fab fa-whatsapp"></i> Chat WhatsApp
                                    </a>
                                </div>
                                <div class="col-md-6">
                                    <h6><i class="fas fa-phone text-primary"></i> Telepon</h6>
                                    <p class="mb-2">Hubungi langsung customer service kami</p>
                                    <a href="tel:+6285962825173" class="btn btn-primary btn-sm">
                                        <i class="fas fa-phone"></i> Call Center
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </section>
</main>

<style>
.search-reservation {
    background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
    min-height: 70vh;
}

.card {
    transition: transform 0.2s ease-in-out;
}

.card:hover {
    transform: translateY(-2px);
}

.badge {
    font-size: 0.8rem !important;
}

.payment-info {
    border-left: 4px solid #007bff;
}
</style>

<script>
// Same upload functionality as success page
document.getElementById('paymentProofForm')?.addEventListener('submit', function(e) {
    e.preventDefault();
    
    const formData = new FormData(this);
    const submitBtn = this.querySelector('button[type="submit"]');
    const originalText = submitBtn.innerHTML;
    
    submitBtn.disabled = true;
    submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Uploading...';
    
    fetch(this.action, {
        method: 'POST',
        body: formData,
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            alert('Bukti pembayaran berhasil diupload!');
            location.reload(); // Refresh to show updated status
        } else {
            alert(data.message || 'Gagal upload bukti pembayaran');
        }
    })
    .catch(error => {
        alert('Terjadi kesalahan. Silakan coba lagi.');
    })
    .finally(() => {
        submitBtn.disabled = false;
        submitBtn.innerHTML = originalText;
    });
});
</script>

@include('home.layouts.footer')