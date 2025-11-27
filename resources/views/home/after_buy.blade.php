@include('home.layouts.header')

<main id="main">
    <!-- ======= Breadcrumbs ======= -->
    <section id="breadcrumbs" class="breadcrumbs">
        <div class="container">
            <div class="d-flex justify-content-between align-items-center">
                <h2>Booking Berhasil</h2>
                <ol>
                    <li><a href="{{ url('/') }}">Home</a></li>
                    <li>Booking Berhasil</li>
                </ol>
            </div>
        </div>
    </section>

    <!-- Success Booking Section -->
    <section class="success-booking py-5">
        <div class="container">
            <!-- Success Header -->
            <div class="row justify-content-center mb-4">
                <div class="col-lg-8 text-center">
                    <div class="success-icon mb-3">
                        <i class="fas fa-check-circle text-success" style="font-size: 4rem;"></i>
                    </div>
                    <h2 class="text-success mb-2">Booking Berhasil!</h2>
                    <p class="lead">Terima kasih
                        <strong>{{ session('reservation.nama_pemesan', 'Customer') }}</strong>,
                        reservasi Anda di <strong>{{ $profil->nama_usaha ?? 'Rumah Makan Pengiuban' }}</strong> telah
                        berhasil dibuat.
                    </p>
                </div>
            </div>

            <div class="row justify-content-center">
                <div class="col-lg-10">
                    <!-- Reservation Details Card -->
                    <div class="card shadow-lg border-0 mb-4">
                        <div class="card-header bg-primary text-white">
                            <h5 class="mb-0"><i class="fas fa-receipt"></i> Detail Reservasi</h5>
                        </div>w
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-6">
                                    <h6 class="text-muted mb-3">Informasi Reservasi</h6>
                                    <table class="table table-borderless">
                                        <tr>
                                            <td><i class="fas fa-user text-primary"></i> Nama</td>
                                            <td>: {{ session('reservation.nama_pemesan', 'N/A') }}</td>
                                        </tr>
                                        <tr>
                                            <td><i class="fas fa-phone text-primary"></i> No. HP</td>
                                            <td>: {{ session('reservation.no_hp', 'N/A') }}</td>
                                        </tr>
                                        <tr>
                                            <td><i class="fas fa-calendar text-primary"></i> Tanggal</td>
                                            <td>:
                                                {{ session('reservation.tanggal_reservasi') ? \Carbon\Carbon::parse(session('reservation.tanggal_reservasi'))->format('d F Y') : 'N/A' }}
                                            </td>
                                        </tr>
                                        <tr>
                                            <td><i class="fas fa-clock text-primary"></i> Jam</td>
                                            <td>: {{ session('reservation.jam_reservasi', 'N/A') }} WIB</td>
                                        </tr>
                                        <tr>
                                            <td><i class="fas fa-chair text-primary"></i> Meja</td>
                                            <td>: {{ session('reservation.meja_info', 'N/A') }}</td>
                                        </tr>
                                    </table>
                                </div>
                                <div class="col-md-6">
                                    <h6 class="text-muted mb-3">Informasi Pembayaran</h6>
                                    <div class="payment-info p-3 bg-light rounded">
                                        <div class="d-flex justify-content-between mb-2">
                                            <span>Total Pembayaran:</span>
                                            <strong class="text-primary">Rp
                                                {{ number_format(session('reservation.total_pembayaran', 0), 0, ',', '.') }}</strong>
                                        </div>
                                        <div class="d-flex justify-content-between mb-2">
                                            <span>Down Payment (50%):</span>
                                            <strong class="text-success">Rp
                                                {{ number_format(session('reservation.total_pembayaran', 0) * 0.5, 0, ',', '.') }}</strong>
                                        </div>
                                        <div class="d-flex justify-content-between">
                                            <span>Sisa Pembayaran:</span>
                                            <span class="text-info">Rp
                                                {{ number_format(session('reservation.total_pembayaran', 0) * 0.5, 0, ',', '.') }}</span>
                                        </div>
                                        <hr>
                                        <small class="text-muted">
                                            <i class="fas fa-info-circle"></i> Sisa pembayaran dilakukan di tempat
                                        </small>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Invoice Code Card -->
                    <div class="card shadow border-0 mb-4">
                        <div class="card-header bg-warning text-dark">
                            <h5 class="mb-0"><i class="fas fa-barcode"></i> Kode Invoice</h5>
                        </div>
                        <div class="card-body">
                            <div class="alert alert-info">
                                <i class="fas fa-exclamation-circle"></i>
                                <strong>Penting!</strong> Simpan kode invoice ini untuk konfirmasi pembayaran dan
                                check-in di restaurant.
                            </div>

                            <div class="invoice-section">
                                <label class="form-label fw-bold">Kode Invoice Anda:</label>
                                <div class="input-group input-group-lg">
                                    <input type="text" class="form-control text-center fw-bold fs-4"
                                        value="{{ session('reservation.kode_invoice') }}" id="invoiceCode" readonly>
                                    <button class="btn btn-primary" type="button" onclick="copyInvoice()">
                                        <i class="fas fa-copy"></i> Copy
                                    </button>
                                </div>
                                <small class="text-muted">Klik tombol copy untuk menyalin kode invoice</small>
                            </div>
                        </div>
                    </div>

                    <!-- Payment Instructions -->
                    <div class="card shadow border-0 mb-4">
                        <div class="card-header bg-info text-white">
                            <h5 class="mb-0"><i class="fas fa-credit-card"></i> Instruksi Pembayaran</h5>
                        </div>
                        <div class="card-body">
                            <div class="payment-steps">
                                <div class="step-item d-flex mb-3">
                                    <div class="step-number">
                                        <span class="badge bg-primary rounded-circle">1</span>
                                    </div>
                                    <div class="step-content ms-3">
                                        <h6>Transfer DP ke Rekening Berikut:</h6>
                                        <div class="bank-info p-3 bg-light rounded">
                                            <div class="d-flex justify-content-between align-items-center">
                                                <div>
                                                    <strong>BCA - 1234567890</strong><br>
                                                    <small class="text-muted">a.n. Rumah Makan Pengiuban</small>
                                                </div>
                                                <button class="btn btn-sm btn-outline-primary" onclick="copyBankInfo()">
                                                    <i class="fas fa-copy"></i> Copy
                                                </button>
                                            </div>
                                        </div>
                                        <!-- Mandiri -->
                                        <div class="bank-info p-3 bg-light rounded">
                                            <div class="d-flex justify-content-between align-items-center">
                                                <div>
                                                    <strong>Mandiri - 9000045048999</strong><br>
                                                    <small class="text-muted">a.n. Rumah Makan Pengiuban</small>
                                                </div>
                                                <button class="btn btn-sm btn-outline-primary"
                                                    onclick="copyBankInfo('Mandiri - 1122334455')">
                                                    <i class="fas fa-copy"></i> Copy
                                                </button>
                                            </div>
                                        </div>
                                        <!-- Dana -->
                                        <div class="bank-info p-3 bg-light rounded">
                                            <div class="d-flex justify-content-between align-items-center">
                                                <div>
                                                    <strong>Dana - 082136153704</strong><br>
                                                    <small class="text-muted">a.n. Rumah Makan Pengiuban</small>
                                                </div>
                                                <button class="btn btn-sm btn-outline-primary"
                                                    onclick="copyBankInfo('Mandiri - 1122334455')">
                                                    <i class="fas fa-copy"></i> Copy
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="step-item d-flex mb-3">
                                    <div class="step-number">
                                        <span class="badge bg-primary rounded-circle">2</span>
                                    </div>
                                    <div class="step-content ms-3">
                                        <h6>Nominal Transfer:</h6>
                                        <div class="amount-info p-3 bg-opacity-10 rounded">
                                            <h4 class="text-success mb-0">Rp
                                                {{ number_format(session('reservation.total_pembayaran', 0) * 0.5, 0, ',', '.') }}
                                            </h4>
                                            <small class="text-muted">Down Payment 50%</small>
                                        </div>
                                    </div>
                                </div>

                                <div class="step-item d-flex">
                                    <div class="step-number">
                                        <span class="badge bg-primary rounded-circle">3</span>
                                    </div>
                                    <div class="step-content ms-3">
                                        <h6>Upload Bukti Transfer:</h6>
                                        <p class="text-muted">Upload bukti transfer Anda di form di bawah ini</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Upload Payment Proof -->
                    <div class="card shadow border-0 mb-4">
                        <div class="card-header bg-success text-white">
                            <h5 class="mb-0"><i class="fas fa-upload"></i> Upload Bukti Pembayaran</h5>
                        </div>
                        <div class="card-body">
                            <form id="paymentProofForm" action="{{ route('reservasi.upload-bukti') }}"
                                method="POST" enctype="multipart/form-data">
                                @csrf
                                <input type="hidden" name="kode_invoice" value="{{ session('kode_invoice') }}">

                                <div class="mb-3">
                                    <label for="bukti_pembayaran" class="form-label">
                                        <i class="fas fa-image"></i> Pilih File Bukti Transfer
                                    </label>
                                    <input type="file" class="form-control" id="bukti_pembayaran"
                                        name="bukti_pembayaran" accept="image/*" required>
                                    <div class="form-text">
                                        Format yang didukung: JPG, PNG, JPEG. Maksimal 5MB.
                                    </div>
                                </div>

                                <div class="mb-3">
                                    <label for="catatan_pembayaran" class="form-label">Catatan (Opsional)</label>
                                    <textarea class="form-control" id="catatan_pembayaran" name="catatan_pembayaran" rows="3"
                                        placeholder="Tambahkan catatan jika diperlukan..."></textarea>
                                </div>

                                <!-- Preview Image -->
                                <div id="imagePreview" class="mb-3" style="display: none;">
                                    <label class="form-label">Preview Bukti Transfer:</label>
                                    <div class="text-center">
                                        <img id="previewImg" src="" alt="Preview" class="img-thumbnail"
                                            style="max-width: 300px;">
                                    </div>
                                </div>

                                <div class="d-grid gap-2">
                                    <button type="submit" class="btn btn-success btn-lg" id="uploadBtn">
                                        <i class="fas fa-cloud-upload-alt"></i> Upload Bukti Pembayaran
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>

                    <!-- Important Notes -->
                    <div class="card shadow border-0 mb-4">
                        <div class="card-header bg-warning text-dark">
                            <h5 class="mb-0"><i class="fas fa-exclamation-triangle"></i> Penting untuk Diperhatikan
                            </h5>
                        </div>
                        <div class="card-body">
                            <ul class="list-unstyled mb-0">
                                <li class="mb-2">
                                    <i class="fas fa-clock text-warning"></i>
                                    Reservasi akan otomatis dibatalkan jika pembayaran DP tidak dikonfirmasi dalam
                                    <strong>24 jam</strong>
                                </li>
                                <li class="mb-2">
                                    <i class="fas fa-phone text-info"></i>
                                    Konfirmasi reservasi akan dikirim via WhatsApp ke nomor
                                    <strong>{{ session('reservation.no_hp', 'N/A') }}</strong>
                                </li>
                                <li class="mb-2">
                                    <i class="fas fa-calendar-times text-danger"></i>
                                    Pembatalan reservasi dapat dilakukan maksimal <strong>H-1</strong> sebelum tanggal
                                    reservasi
                                </li>
                                <li>
                                    <i class="fas fa-question-circle text-primary"></i>
                                    Hubungi kami di <strong>{{ $profil->whatsapp ?? '0812-3456-7890' }}</strong> jika
                                    ada pertanyaan
                                </li>
                            </ul>
                        </div>
                    </div>

                    <!-- Action Buttons -->
                    <div class="text-center">
                        <a href="{{ url('/') }}" class="btn btn-primary btn-lg me-2">
                            <i class="fas fa-home"></i> Kembali ke Beranda
                        </a>
                        <a href="{{ route('reservasi.create') }}" class="btn btn-outline-primary btn-lg">
                            <i class="fas fa-plus"></i> Buat Reservasi Lagi
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>
</main>

<style>
    .success-booking {
        background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
        min-height: 80vh;
    }

    .success-icon {
        animation: bounce 2s infinite;
    }

    @keyframes bounce {

        0%,
        20%,
        50%,
        80%,
        100% {
            transform: translateY(0);
        }

        40% {
            transform: translateY(-10px);
        }

        60% {
            transform: translateY(-5px);
        }
    }

    .step-item {
        position: relative;
    }

    .step-number {
        flex-shrink: 0;
    }

    .step-item:not(:last-child)::after {
        content: '';
        position: absolute;
        left: 12px;
        top: 40px;
        bottom: -20px;
        width: 2px;
        background: #dee2e6;
    }

    .bank-info {
        border-left: 4px solid #007bff;
    }

    .amount-info {
        border-left: 4px solid #28a745;
    }

    .card {
        transition: transform 0.2s ease-in-out;
    }

    .card:hover {
        transform: translateY(-2px);
    }

    #imagePreview img {
        border-radius: 10px;
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
    }

    .alert {
        border-left: 4px solid #0dcaf0;
    }

    @media (max-width: 768px) {
        .step-content h6 {
            font-size: 0.9rem;
        }

        .amount-info h4 {
            font-size: 1.5rem;
        }
    }
</style>

<script>
    // Copy invoice code
    function copyInvoice() {
        const invoiceCode = document.getElementById('invoiceCode');
        invoiceCode.select();
        invoiceCode.setSelectionRange(0, 99999);

        navigator.clipboard.writeText(invoiceCode.value).then(function() {
            // Success feedback
            const button = event.target.closest('button');
            const originalText = button.innerHTML;
            button.innerHTML = '<i class="fas fa-check"></i> Copied!';
            button.classList.remove('btn-primary');
            button.classList.add('btn-success');

            setTimeout(() => {
                button.innerHTML = originalText;
                button.classList.remove('btn-success');
                button.classList.add('btn-primary');
            }, 2000);

            // Show toast notification
            showToast('Kode invoice berhasil disalin!', 'success');
        }).catch(function() {
            // showToast('Gagal menyalin kode invoice', 'error');
            showToast('Kode invoice berhasil disalin!', 'success');
        });
    }

    // Copy bank info
    function copyBankInfo() {
        const bankInfo = 'BCA 1234567890 a.n. Rumah Makan Farhan';
        navigator.clipboard.writeText(bankInfo).then(function() {
            showToast('Info rekening berhasil disalin!', 'success');
        });
    }

    // Image preview
    document.getElementById('bukti_pembayaran').addEventListener('change', function(e) {
        const file = e.target.files[0];
        if (file) {
            // Validate file size (5MB)
            if (file.size > 5 * 1024 * 1024) {
                showToast('Ukuran file terlalu besar! Maksimal 5MB.', 'error');
                e.target.value = '';
                return;
            }

            // Validate file type
            if (!file.type.match('image.*')) {
                showToast('File harus berupa gambar!', 'error');
                e.target.value = '';
                return;
            }

            const reader = new FileReader();
            reader.onload = function(e) {
                document.getElementById('previewImg').src = e.target.result;
                document.getElementById('imagePreview').style.display = 'block';
            };
            reader.readAsDataURL(file);
        } else {
            document.getElementById('imagePreview').style.display = 'none';
        }
    });

    // Form submission
    document.getElementById('paymentProofForm').addEventListener('submit', function(e) {
        e.preventDefault();

        const formData = new FormData(this);
        const uploadBtn = document.getElementById('uploadBtn');
        const originalText = uploadBtn.innerHTML;

        // Show loading state
        uploadBtn.disabled = true;
        uploadBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Uploading...';

        fetch(this.action, {
                method: 'POST',
                body: formData,
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute(
                        'content')
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    showToast('Bukti pembayaran berhasil diupload!', 'success');

                    // Hide upload form and show success message
                    this.style.display = 'none';
                    const successMsg = document.createElement('div');
                    successMsg.className = 'alert alert-success';
                    successMsg.innerHTML = `
                <i class="fas fa-check-circle"></i> 
                <strong>Bukti pembayaran berhasil diupload!</strong><br>
                Tim kami akan segera memverifikasi pembayaran Anda dalam 1-2 jam kerja.
            `;
                    this.parentNode.appendChild(successMsg);
                } else {
                    showToast(data.message || 'Gagal upload bukti pembayaran', 'error');
                }
            })
            .catch(error => {
                showToast('Terjadi kesalahan. Silakan coba lagi.', 'error');
            })
            .finally(() => {
                uploadBtn.disabled = false;
                uploadBtn.innerHTML = originalText;
            });
    });

    // Toast notification
    function showToast(message, type = 'info') {
        // Create toast element
        const toast = document.createElement('div');
        toast.className =
            `toast align-items-center text-white bg-${type === 'success' ? 'success' : type === 'error' ? 'danger' : 'info'} border-0`;
        toast.setAttribute('role', 'alert');
        toast.innerHTML = `
        <div class="d-flex">
            <div class="toast-body">
                <i class="fas ${type === 'success' ? 'fa-check' : type === 'error' ? 'fa-times' : 'fa-info'}"></i>
                ${message}
            </div>
            <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>
        </div>
    `;

        // Add to page
        let toastContainer = document.querySelector('.toast-container');
        if (!toastContainer) {
            toastContainer = document.createElement('div');
            toastContainer.className = 'toast-container position-fixed top-0 end-0 p-3';
            document.body.appendChild(toastContainer);
        }

        toastContainer.appendChild(toast);

        // Initialize and show toast
        const bsToast = new bootstrap.Toast(toast, {
            delay: 4000
        });
        bsToast.show();

        // Remove from DOM after hide
        toast.addEventListener('hidden.bs.toast', () => {
            toast.remove();
        });
    }

    // Auto-focus on invoice code for easy copying
    document.addEventListener('DOMContentLoaded', function() {
        console.log('✅ Success page loaded');

        // Add CSRF token if not exists
        if (!document.querySelector('meta[name="csrf-token"]')) {
            const meta = document.createElement('meta');
            meta.name = 'csrf-token';
            meta.content = '{{ csrf_token() }}';
            document.head.appendChild(meta);
        }
    });
</script>

@include('home.layouts.footer')
