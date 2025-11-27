{{-- File: resources/views/home/search_reservation.blade.php --}}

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
                                    <ul class="mb-0">
                                        @foreach ($errors->all() as $error)
                                            <li><i class="fas fa-exclamation-circle"></i> {{ $error }}</li>
                                        @endforeach
                                    </ul>
                                </div>
                            @endif

                            <form action="{{ route('reservasi.search') }}" method="POST">
                                @csrf
                                <div class="mb-3">
                                    <label for="kode_invoice" class="form-label">
                                        <i class="fas fa-barcode"></i> Masukkan Kode Invoice
                                    </label>
                                    <div class="input-group input-group-lg">
                                        <input type="text" class="form-control @error('kode_invoice') is-invalid @enderror" 
                                               id="kode_invoice" name="kode_invoice" 
                                               placeholder="Contoh: INV-ABC123XYZ" 
                                               value="{{ old('kode_invoice') }}" required>
                                        <button class="btn btn-primary" type="submit">
                                            <i class="fas fa-search"></i> Cari
                                        </button>
                                    </div>
                                    <div class="form-text">
                                        Masukkan kode invoice yang Anda terima setelah booking
                                    </div>
                                    @error('kode_invoice')
                                        <div class="invalid-feedback d-block">{{ $message }}</div>
                                    @enderror
                                </div>
                            </form>

                            <!-- Tips Section -->
                            <div class="mt-4">
                                <h6><i class="fas fa-lightbulb text-warning"></i> Tips Mencari Kode Invoice:</h6>
                                <ul class="small text-muted">
                                    <li>Kode invoice dikirim via WhatsApp setelah booking berhasil</li>
                                    <li>Format kode: INV-XXXXXXXXX (huruf besar)</li>
                                    <li>Periksa chat WhatsApp atau email konfirmasi</li>
                                    <li>Jika tidak menemukan, hubungi customer service</li>
                                </ul>
                            </div>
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
                                            <td><i class="fas fa-barcode text-primary"></i> Kode Invoice</td>
                                            <td>: <strong>{{ $reservation->kode_invoice }}</strong></td>
                                        </tr>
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
                                <!-- Menu Pesanan Section - FIXED -->
                                <div class="col-md-6">
                                    <h6 class="text-muted mb-3">Menu Pesanan</h6>
                                    @if($reservation->menus->count() > 0)
                                        <div class="menu-list">
                                            @foreach($reservation->menus as $menu)
                                            <div class="menu-item mb-2 p-2 bg-light rounded">
                                                <strong>{{ $menu->nama_menu }}</strong><br>
                                                <small class="text-muted">
                                                    <i class="fas fa-utensils"></i> 
                                                    {{-- FIXED: Gunakan 'jumlah' bukan 'quantity' --}}
                                                    {{ $menu->pivot->jumlah }}x - 
                                                    Rp {{ number_format($menu->pivot->harga_saat_pesan, 0, ',', '.') }}
                                                </small>
                                                <br>
                                                <small class="text-info">
                                                    Subtotal: Rp {{ number_format($menu->pivot->jumlah * $menu->pivot->harga_saat_pesan, 0, ',', '.') }}
                                                </small>
                                            </div>
                                            @endforeach
                                            
                                            {{-- Total Menu Summary --}}
                                            <div class="mt-2 p-2 bg-primary bg-opacity-10 rounded">
                                                <small class="fw-bold">
                                                    Total Item: {{ $reservation->menus->sum('pivot.jumlah') }} porsi
                                                </small>
                                            </div>
                                        </div>
                                    @else
                                        <p class="text-muted">Tidak ada menu dipesan</p>
                                    @endif
                                </div>
                            </div>

                            <!-- Payment Info -->
                            <div class="payment-info p-3 bg-light rounded mt-3">
                                <h6><i class="fas fa-calculator text-primary"></i> Rincian Pembayaran</h6>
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
                                <hr>
                                <small class="text-muted">
                                    <i class="fas fa-info-circle"></i> Sisa pembayaran dilakukan di tempat saat datang
                                </small>
                            </div>

                            <!-- Upload Section (if payment not uploaded) -->
                            @if($reservation->status_pembayaran == 'belum bayar')
                            <div class="mt-4">
                                <div class="alert alert-warning">
                                    <i class="fas fa-exclamation-triangle"></i> 
                                    <strong>Perhatian!</strong> Reservasi Anda akan dibatalkan otomatis jika DP tidak dibayar dalam 24 jam.
                                </div>
                                
                                <h6><i class="fas fa-upload text-warning"></i> Upload Bukti Pembayaran DP</h6>
                                <p class="text-muted">Silakan upload bukti transfer DP sebesar <strong>Rp {{ number_format($reservation->total_pembayaran * 0.5, 0, ',', '.') }}</strong></p>
                                
                                <form id="paymentProofForm" action="{{ route('reservasi.upload-bukti') }}" method="POST" enctype="multipart/form-data">
                                    @csrf
                                    <input type="hidden" name="kode_invoice" value="{{ $reservation->kode_invoice }}">
                                    
                                    <div class="row">
                                        <div class="col-md-8">
                                            <input type="file" class="form-control" name="bukti_pembayaran" 
                                                   accept="image/*" required>
                                            <small class="form-text text-muted">Format: JPG, PNG, JPEG. Maksimal 5MB</small>
                                        </div>
                                        <div class="col-md-4">
                                            <button type="submit" class="btn btn-success w-100">
                                                <i class="fas fa-upload"></i> Upload Bukti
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
                                @if($reservation->status_pembayaran == 'dp')
                                    <div class="alert alert-success mt-3">
                                        <i class="fas fa-check-circle"></i> 
                                        Bukti pembayaran Anda telah diterima dan diverifikasi. Reservasi dikonfirmasi!
                                    </div>
                                @endif
                            </div>
                            @endif

                            <!-- Notes -->
                            @if($reservation->catatan)
                            <div class="mt-3">
                                <h6><i class="fas fa-sticky-note text-info"></i> Catatan Reservasi</h6>
                                <div class="p-3 bg-info bg-opacity-10 rounded">
                                    <p class="mb-0">{{ $reservation->catatan }}</p>
                                </div>
                            </div>
                            @endif

                            <!-- Action Buttons -->
                            <div class="text-center mt-4">
                                <a href="{{ route('reservasi.search-form') }}" class="btn btn-secondary me-2">
                                    <i class="fas fa-search"></i> Cari Reservasi Lain
                                </a>
                                <a href="{{ url('/') }}" class="btn btn-primary">
                                    <i class="fas fa-home"></i> Kembali ke Beranda
                                </a>
                            </div>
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
                                <div class="col-md-4">
                                    <h6><i class="fas fa-whatsapp text-success"></i> WhatsApp</h6>
                                    <p class="mb-2">Chat untuk bantuan cepat</p>
                                    <a href="https://wa.me/6282138666588?text=Halo, saya butuh bantuan untuk reservasi" 
                                       class="btn btn-success btn-sm" target="_blank">
                                        <i class="fab fa-whatsapp"></i> Chat WhatsApp
                                    </a>
                                </div>
                                <div class="col-md-4">
                                    <h6><i class="fas fa-phone text-primary"></i> Telepon</h6>
                                    <p class="mb-2">Hubungi customer service</p>
                                    <a href="tel:+6282138666588" class="btn btn-primary btn-sm">
                                        <i class="fas fa-phone"></i> Call Center
                                    </a>
                                </div>
                                <div class="col-md-4">
                                    <h6><i class="fas fa-calendar-plus text-warning"></i> Reservasi Baru</h6>
                                    <p class="mb-2">Buat reservasi baru</p>
                                    <a href="{{ route('reservasi.create') }}" class="btn btn-warning btn-sm">
                                        <i class="fas fa-plus"></i> Booking Baru
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </section>
</main><div class="card-header bg-info text-white">
                            <h5 class="mb-0"><i class="fas fa-question-circle"></i> Butuh Bantuan?</h5>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-6">
                                    <h6><i class="fas fa-whatsapp text-success"></i> WhatsApp</h6>
                                    <p class="mb-2">Hubungi kami via WhatsApp untuk bantuan cepat</p>
                                    <a href="https://wa.me/6282138666588" class="btn btn-success btn-sm" target="_blank">
                                        <i class="fab fa-whatsapp"></i> Chat WhatsApp
                                    </a>
                                </div>
                                <div class="col-md-6">
                                    <h6><i class="fas fa-phone text-primary"></i> Telepon</h6>
                                    <p class="mb-2">Hubungi langsung customer service kami</p>
                                    <a href="tel:+6282138666588" class="btn btn-primary btn-sm">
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