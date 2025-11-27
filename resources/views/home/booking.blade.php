@include('home.layouts.header')

<main id="main">
    <!-- ======= Breadcrumbs ======= -->
    <section id="breadcrumbs" class="breadcrumbs">
        <div class="container">
            <div class="d-flex justify-content-between align-items-center">
                <h2>Reservasi Meja & Booking Menu</h2>
                <ol>
                    <li><a href="{{ url('/') }}">Home</a></li>
                    <li>Reservasi Meja & Booking Menu</li>
                </ol>
            </div>
        </div>
    </section>

    <section id="contact-us" class="contact-us">
        <div class="container">
            {{-- Error Messages --}}
            @if ($errors->any())
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <strong>Terjadi Kesalahan!</strong>
                    <ul class="mb-0 mt-2">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            <div class="row">
                <!-- Formulir Reservasi -->
                <div class="col-lg-6">
                    <h3>Formulir Reservasi Meja & Booking Menu</h3>
                    <p>Isi data dengan lengkap dan benar</p>

                    <form action="{{ route('reservasi.store') }}" method="POST" id="reservationForm"
                        onsubmit="return validateAndConfirm();">
                        @csrf

                        <!-- Nama Pemesan -->
                        <div class="form-group mb-3">
                            <label>Nama Panggilan/Lengkap</label>
                            <small class="form-text text-danger">*Wajib Diisi</small>
                            <input type="text" class="form-control @error('nama_pemesan') is-invalid @enderror" 
                                   name="nama_pemesan" placeholder="Nama" required
                                   id="nama_pemesan" value="{{ old('nama_pemesan') }}" 
                                   onchange="updateDetailPesanan()">
                            @error('nama_pemesan')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Nomor HP -->
                        <div class="form-group mb-3">
                            <label>Nomor HP</label>
                            <small class="form-text text-danger">*Wajib Diisi</small>
                            <input type="tel" class="form-control @error('no_hp') is-invalid @enderror" 
                                   name="no_hp" placeholder="08xxxxxxxxxx" required
                                   id="no_hp" value="{{ old('no_hp') }}" 
                                   pattern="[0-9]{10,13}" onchange="updateDetailPesanan()">
                            @error('no_hp')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <small class="form-text text-muted">Format: 08xxxxxxxxxx (10-13 digit)</small>
                        </div>

                        <!-- Tanggal Pemesanan -->
                        <div class="form-group mb-3">
                            <label>Tanggal Pemesanan</label>
                            <small class="form-text text-danger">*Wajib Diisi</small>
                            <input type="date" class="form-control @error('tanggal_reservasi') is-invalid @enderror" 
                                   name="tanggal_reservasi"
                                   min="{{ \Carbon\Carbon::now()->format('Y-m-d') }}"
                                   max="{{ \Carbon\Carbon::now()->addDays(21)->format('Y-m-d') }}" required
                                   id="tanggal_reservasi" value="{{ old('tanggal_reservasi') }}" 
                                   onchange="updateDetailPesanan()">
                            @error('tanggal_reservasi')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <small class="form-text text-muted">Maksimal 21 hari ke depan</small>
                        </div>

                        <!-- Pilih Meja -->
                        <div class="form-group mb-3">
                            <label>Pilih Meja Yang Ingin Direservasi</label>
                            <small class="form-text text-danger">*Wajib Dipilih</small>
                            <select class="form-control @error('meja_id') is-invalid @enderror" 
                                    name="meja_id" required id="meja_id" onchange="updateDetailPesanan()">
                                <option value="">Pilih Meja</option>
                                @foreach ($tables as $meja)
                                    <option value="{{ $meja->id }}" 
                                            data-nomor="{{ $meja->nomor_meja }}" 
                                            data-kapasitas="{{ $meja->kapasitas_meja }}"
                                            {{ old('meja_id') == $meja->id ? 'selected' : '' }}>
                                        Meja {{ $meja->nomor_meja }} - Kapasitas {{ $meja->kapasitas_meja }} orang
                                    </option>
                                @endforeach
                            </select>
                            @error('meja_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Jam Pemesanan -->
                        <div class="form-group mb-3">
                            <label>Jam Pemesanan</label>
                            <small class="form-text text-danger">*Wajib Diisi</small>
                            <select class="form-control @error('jam_reservasi') is-invalid @enderror" 
                                    name="jam_reservasi" required id="jam_reservasi" 
                                    onchange="updateDetailPesanan()" disabled>
                                <option value="">Pilih meja dan tanggal terlebih dahulu</option>
                            </select>
                            @error('jam_reservasi')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <small class="form-text text-muted">Jam operasional: 10:00 - 20:00</small>
                            <div id="timeslot-info" class="mt-2"></div>
                        </div>

                        <!-- Pilih Menu Section -->
                        <div class="form-group mb-3">
                            <label>Pilih Menu Yang Ingin Dipesan</label>
                            <small class="form-text text-danger">*Minimal pilih 1 menu</small>
                            
                            <!-- Menu Selection Container -->
                            <div id="menuContainer">
                                <div class="menu-item-row mb-2" data-index="0">
                                    <div class="row">
                                        <div class="col-7">
                                            <select class="form-control menu-select @error('menus.0.id') is-invalid @enderror" 
                                                    name="menus[0][id]" onchange="handleMenuChange(0)">
                                                <option value="">Pilih Menu</option>
                                                @foreach ($menus as $menu)
                                                    <option value="{{ $menu->id_menu }}" 
                                                            data-harga="{{ $menu->harga }}" 
                                                            data-nama="{{ $menu->nama_menu }}"
                                                            data-stok="{{ $menu->stok }}"
                                                            data-kategori="{{ $menu->kategori }}"
                                                            {{ $menu->stok == 'Habis' ? 'disabled' : '' }}>
                                                        {{ $menu->nama_menu }} - {{ $menu->formatted_price }}
                                                        @if($menu->stok == 'Habis')
                                                            <small>(HABIS)</small>
                                                        @endif
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div class="col-3">
                                            <input type="number" class="form-control quantity-input @error('menus.0.quantity') is-invalid @enderror" 
                                                   name="menus[0][quantity]" 
                                                   placeholder="Jumlah" min="1" max="50" 
                                                   onchange="handleQuantityChange(0)" disabled>
                                        </div>
                                        <div class="col-2">
                                            <button type="button" class="btn btn-danger btn-sm remove-menu" 
                                                    onclick="removeMenuRow(0)" disabled title="Hapus menu ini">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Add Menu Button -->
                            <button type="button" class="btn btn-success btn-sm mt-2" onclick="addMenuRow()">
                                <i class="fas fa-plus"></i> Tambah Menu
                            </button>
                            
                            @error('menus')
                                <div class="text-danger mt-1"><small>{{ $message }}</small></div>
                            @enderror
                        </div>

                        <!-- Catatan -->
                        <div class="form-group mb-3">
                            <label>Catatan (Opsional)</label>
                            <textarea class="form-control @error('catatan') is-invalid @enderror" 
                                      name="catatan" rows="3" 
                                      placeholder="Tulis catatan khusus untuk pesanan Anda (opsional)">{{ old('catatan') }}</textarea>
                            @error('catatan')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Hidden inputs untuk data yang akan dikirim -->
                        <div id="hiddenInputs"></div>

                        <!-- Submit Button -->
                        <div class="text-center">
                            <button class="btn btn-success btn-lg" type="submit" id="submitBtn" disabled>
                                <i class="fas fa-calendar-check"></i> Booking Sekarang!
                            </button>
                        </div>
                    </form>
                </div>

                <!-- Detail Pesanan -->
                <div class="col-lg-6">
                    <div class="card shadow">
                        <div class="card-header bg-primary text-white">
                            <h4 class="mb-0"><i class="fas fa-receipt"></i> Detail Pesanan</h4>
                        </div>
                        <div class="card-body">
                            <div id="detailPesanan">
                                <p class="text-muted text-center">
                                    <i class="fas fa-info-circle"></i><br>
                                    Silakan isi formulir reservasi di samping.<br>
                                    Detail pesanan akan tampil di sini.
                                </p>
                            </div>
                        </div>
                    </div>

                    <!-- Info Tambahan -->
                    <div class="card mt-3">
                        <div class="card-body">
                            <h6 class="card-title"><i class="fas fa-info-circle text-primary"></i> Informasi Penting</h6>
                            <ul class="small mb-0">
                                <li>Pembayaran DP 50% diperlukan untuk konfirmasi reservasi</li>
                                <li>Sisa pembayaran dilakukan di tempat</li>
                                <li>Reservasi dapat dibatalkan maksimal H-1</li>
                                <li>Konfirmasi reservasi akan dikirim via WhatsApp</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</main>

<style>
.menu-item-row {
    border: 1px solid #e0e0e0;
    border-radius: 8px;
    padding: 12px;
    background-color: #f9f9f9;
    transition: all 0.3s ease;
}

.menu-item-row:hover {
    background-color: #f0f0f0;
    transform: translateY(-1px);
}

.remove-menu:disabled {
    opacity: 0.5;
    cursor: not-allowed;
}

.card-header {
    border-radius: 0.375rem 0.375rem 0 0 !important;
}

#detailPesanan .detail-row {
    padding: 8px 0;
    border-bottom: 1px solid #eee;
}

#detailPesanan .detail-row:last-child {
    border-bottom: none;
}

.total-section {
    background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
    padding: 20px;
    border-radius: 8px;
    margin-top: 15px;
    border: 1px solid #dee2e6;
}

.alert-warning {
    background-color: #fff3cd;
    border-color: #ffeaa7;
    color: #856404;
}

.btn-success:disabled {
    opacity: 0.6;
    cursor: not-allowed;
}

.form-control:focus {
    border-color: #28a745;
    box-shadow: 0 0 0 0.2rem rgba(40, 167, 69, 0.25);
}

.invalid-feedback {
    display: block;
}

.is-invalid {
    border-color: #dc3545;
}

/* FIXED: Styling untuk disabled options */
#jam_reservasi option:disabled {
    color: #6c757d !important;
    font-style: italic;
    background-color: #f8f9fa;
}

#jam_reservasi option[style*="color: #dc3545"] {
    background-color: #f8d7da;
}

#jam_reservasi option[style*="color: #6c757d"] {
    background-color: #e9ecef;
}

@media (max-width: 768px) {
    .menu-item-row .col-7 {
        flex: 0 0 60%;
        max-width: 60%;
    }
    
    .menu-item-row .col-3 {
        flex: 0 0 25%;
        max-width: 25%;
    }
    
    .menu-item-row .col-2 {
        flex: 0 0 15%;
        max-width: 15%;
    }
}
</style>

<script>
let menuCounter = 1;
let selectedMenus = {};

// Data menu dari server (untuk validasi stok)
const menuData = @json($menus->keyBy('id_menu'));

// FIXED: Function untuk load available time slots dengan fallback
async function loadAvailableTimeSlots(mejaId, tanggal) {
    if (!mejaId || !tanggal) {
        resetTimeSlots();
        return;
    }

    console.log(`🔄 Loading time slots for meja ${mejaId} on ${tanggal}`);

    // FALLBACK: Static time slots jika API tidak tersedia
    const allTimeSlots = [
        '10:00', '10:30', '11:00', '11:30',
        '12:00', '12:30', '13:00', '13:30', '14:00', '14:30',
        '15:00', '15:30', '16:00', '16:30', '17:00', '17:30',
        '18:00', '18:30', '19:00', '19:30', '20:00', 
    ];

    try {
        const response = await fetch(`/reservasi/available-timeslots?meja_id=${mejaId}&tanggal=${tanggal}`);
        
        if (response.ok) {
            const data = await response.json();
            // FIXED: Pass both available and booked slots
            populateTimeSlots(
                data.available_slots || allTimeSlots, 
                data.booked_slots || []
            );
            console.log('✅ Time slots loaded from API');
        } else {
            throw new Error('Route not found');
        }
    } catch (error) {
        console.log('⚠️ Using static time slots as fallback');
        // FIXED: Fallback tanpa info booked slots
        populateTimeSlots(allTimeSlots, []);
    }
}

// FIXED: Function untuk populate time slots dengan disable booked slots
function populateTimeSlots(availableSlots, bookedSlots = []) {
    const jamSelect = document.getElementById('jam_reservasi');
    const currentValue = jamSelect.value; // SIMPAN nilai yang sudah dipilih
    
    jamSelect.innerHTML = '<option value="">Pilih jam yang tersedia</option>';
    
    // FIXED: Tampilkan semua slot waktu, disable yang sudah terbooked
    const allTimeSlots = [
        '10:00', '10:30', '11:00', '11:30',
        '12:00', '12:30', '13:00', '13:30', '14:00', '14:30',
        '15:00', '15:30', '16:00', '16:30', '17:00', '17:30',
        '18:00', '18:30', '19:00', '19:30', '20:00', 
    ];
    
    let availableCount = 0;
    
    allTimeSlots.forEach(slot => {
        const option = document.createElement('option');
        option.value = slot;
        
        const isBooked = bookedSlots.includes(slot);
        const isAvailable = availableSlots.includes(slot);
        
        if (isBooked) {
            // Slot sudah terbooked
            option.textContent = slot + ' WIB (Sudah Dipesan)';
            option.disabled = true;
            option.style.color = '#dc3545';
            option.style.fontStyle = 'italic';
        } else if (!isAvailable) {
            // Slot tidak tersedia (lewat waktu untuk hari ini)
            option.textContent = slot + ' WIB (Tidak Tersedia)';
            option.disabled = true;
            option.style.color = '#6c757d';
            option.style.fontStyle = 'italic';
        } else {
            // Slot tersedia
            option.textContent = slot + ' WIB';
            availableCount++;
        }
        
        jamSelect.appendChild(option);
    });
    
    // RESTORE nilai yang sudah dipilih sebelumnya
    if (currentValue && availableSlots.includes(currentValue)) {
        jamSelect.value = currentValue;
    }
    
    jamSelect.disabled = false;
    
    // Update info text
    const infoText = availableCount > 0 
        ? `<small class="text-success"><i class="fas fa-check-circle"></i> ${availableCount} slot waktu tersedia</small>`
        : '<small class="text-danger"><i class="fas fa-times-circle"></i> Tidak ada slot waktu yang tersedia untuk tanggal ini</small>';
    
    document.getElementById('timeslot-info').innerHTML = infoText;
}

// FIXED: Function untuk menambah baris menu baru (tanpa blade syntax)
function addMenuRow() {
    const container = document.getElementById('menuContainer');
    const newRow = document.createElement('div');
    newRow.className = 'menu-item-row mb-2';
    newRow.setAttribute('data-index', menuCounter);
    
    // FIXED: Gunakan JavaScript untuk build options, bukan blade syntax
    let menuOptions = '<option value="">Pilih Menu</option>';
    
    // Build menu options dari data yang sudah ada
    Object.values(menuData).forEach(menu => {
        const isDisabled = menu.stok === 'Habis' ? 'disabled' : '';
        const stockInfo = menu.stok === 'Habis' ? ' (HABIS)' : '';
        
        menuOptions += `
            <option value="${menu.id_menu}" 
                    data-harga="${menu.harga}" 
                    data-nama="${menu.nama_menu}"
                    data-stok="${menu.stok}"
                    data-kategori="${menu.kategori}"
                    ${isDisabled}>
                ${menu.nama_menu} - Rp ${parseInt(menu.harga).toLocaleString('id-ID')}${stockInfo}
            </option>
        `;
    });
    
    newRow.innerHTML = `
        <div class="row">
            <div class="col-7">
                <select class="form-control menu-select" name="menus[${menuCounter}][id]" onchange="handleMenuChange(${menuCounter})">
                    ${menuOptions}
                </select>
            </div>
            <div class="col-3">
                <input type="number" class="form-control quantity-input" name="menus[${menuCounter}][quantity]" 
                       placeholder="Jumlah" min="1" max="50" onchange="handleQuantityChange(${menuCounter})" disabled>
            </div>
            <div class="col-2">
                <button type="button" class="btn btn-danger btn-sm remove-menu" onclick="removeMenuRow(${menuCounter})" title="Hapus menu ini">
                    <i class="fas fa-trash"></i>
                </button>
            </div>
        </div>
    `;
    
    container.appendChild(newRow);
    menuCounter++;
    updateRemoveButtons();
}

// Fungsi untuk menghapus baris menu
function removeMenuRow(index) {
    const row = document.querySelector(`[data-index="${index}"]`);
    if (row) {
        // Hapus dari selectedMenus
        delete selectedMenus[index];
        row.remove();
        updateDetailPesanan();
        updateRemoveButtons();
        updateSubmitButton();
    }
}

// Update status tombol hapus
function updateRemoveButtons() {
    const removeButtons = document.querySelectorAll('.remove-menu');
    const menuRows = document.querySelectorAll('.menu-item-row');
    
    removeButtons.forEach(btn => {
        btn.disabled = menuRows.length <= 1;
    });
}

// FIXED: Handle perubahan menu
function handleMenuChange(index) {
    const menuSelect = document.querySelector(`[data-index="${index}"] .menu-select`);
    const quantityInput = document.querySelector(`[data-index="${index}"] .quantity-input`);
    
    if (menuSelect.value) {
        const option = menuSelect.selectedOptions[0];
        const stok = option.dataset.stok;
        
        // Validasi stok untuk enum
        if (stok === 'Habis') {
            alert('Maaf, menu ini sedang habis!');
            menuSelect.value = '';
            quantityInput.disabled = true;
            quantityInput.value = '';
            return;
        }
        
        const menuData = {
            id: menuSelect.value,
            nama: option.dataset.nama,
            harga: parseInt(option.dataset.harga),
            stok: stok,
            kategori: option.dataset.kategori,
            quantity: parseInt(quantityInput.value) || 0
        };
        
        selectedMenus[index] = menuData;
        quantityInput.disabled = false;
        quantityInput.max = 50; // FIXED: Increase max quantity untuk restaurant
        
        // Auto focus ke quantity jika belum diisi
        if (!quantityInput.value) {
            quantityInput.focus();
            quantityInput.value = 1; // Default quantity
            handleQuantityChange(index);
        }
    } else {
        delete selectedMenus[index];
        quantityInput.disabled = true;
        quantityInput.value = '';
        quantityInput.max = 50;
    }
    
    updateDetailPesanan();
    updateSubmitButton();
}

// FIXED: Handle perubahan quantity
function handleQuantityChange(index) {
    const quantityInput = document.querySelector(`[data-index="${index}"] .quantity-input`);
    const quantity = parseInt(quantityInput.value);
    
    if (selectedMenus[index]) {
        const menu = selectedMenus[index];
        
        // FIXED: Increase max quantity untuk restaurant (50 porsi)
        if (quantity > 50) {
            alert('Maksimal pemesanan 50 porsi per menu!');
            quantityInput.value = 50;
            selectedMenus[index].quantity = 50;
        } else {
            selectedMenus[index].quantity = quantity || 0;
        }
        
        updateDetailPesanan();
        updateSubmitButton();
    }
}

// FIXED: Update detail pesanan TANPA reset time slots
function updateDetailPesanan() {
    const namaPemesan = document.getElementById('nama_pemesan').value;
    const noHp = document.getElementById('no_hp').value;
    const mejaSelect = document.getElementById('meja_id');
    const tanggalReservasi = document.getElementById('tanggal_reservasi').value;
    const jamReservasi = document.getElementById('jam_reservasi').value;
    const detailDiv = document.getElementById('detailPesanan');

    // FIXED: JANGAN load time slots di sini - akan reset dropdown!

    let htmlContent = '';

    // Info reservasi
    if (namaPemesan || noHp || mejaSelect.value || tanggalReservasi || jamReservasi) {
        htmlContent += '<div class="mb-3"><h5><i class="fas fa-user"></i> Informasi Reservasi</h5>';
        
        if (namaPemesan) htmlContent += `<div class="detail-row"><strong>Nama:</strong> ${namaPemesan}</div>`;
        if (noHp) htmlContent += `<div class="detail-row"><strong>No. HP:</strong> ${noHp}</div>`;
        if (mejaSelect.value) {
            const selectedOption = mejaSelect.selectedOptions[0];
            htmlContent += `<div class="detail-row"><strong>Meja:</strong> ${selectedOption.dataset.nomor} (${selectedOption.dataset.kapasitas} orang)</div>`;
        }
        if (tanggalReservasi) {
            const date = new Date(tanggalReservasi);
            const options = { weekday: 'long', year: 'numeric', month: 'long', day: 'numeric' };
            htmlContent += `<div class="detail-row"><strong>Tanggal:</strong> ${date.toLocaleDateString('id-ID', options)}</div>`;
        }
        if (jamReservasi) htmlContent += `<div class="detail-row"><strong>Jam:</strong> ${jamReservasi} WIB</div>`;
        
        htmlContent += '</div>';
    }

    // Menu yang dipilih
    const validMenus = Object.values(selectedMenus).filter(menu => menu.quantity > 0);
    
    if (validMenus.length > 0) {
        htmlContent += '<div class="mb-3"><h5><i class="fas fa-utensils"></i> Menu Pesanan</h5>';
        
        // Kelompokkan menu berdasarkan kategori
        const menuByCategory = validMenus.reduce((acc, menu) => {
            if (!acc[menu.kategori]) acc[menu.kategori] = [];
            acc[menu.kategori].push(menu);
            return acc;
        }, {});
        
        let total = 0;
        
        Object.keys(menuByCategory).forEach(kategori => {
            htmlContent += `<div class="mb-2"><small class="text-muted font-weight-bold">${kategori.toUpperCase()}</small></div>`;
            
            menuByCategory[kategori].forEach(menu => {
                const subtotal = menu.harga * menu.quantity;
                total += subtotal;
                
                htmlContent += `
                    <div class="detail-row d-flex justify-content-between">
                        <div>
                            <strong>${menu.nama}</strong><br>
                            <small class="text-muted">Rp ${menu.harga.toLocaleString('id-ID')} x ${menu.quantity}</small>
                            ${menu.stok === 'Habis' ? `<br><small class="text-danger">⚠️ Menu habis</small>` : ''}
                        </div>
                        <div class="text-right">
                            <strong>Rp ${subtotal.toLocaleString('id-ID')}</strong>
                        </div>
                    </div>
                `;
            });
        });
        
        // Total dan DP
        const dp = total * 0.5;
        const sisa = total - dp;
        
        htmlContent += `
            <div class="total-section">
                <div class="row mb-2">
                    <div class="col-8"><strong>Total Harga:</strong></div>
                    <div class="col-4 text-right"><strong class="text-primary">Rp ${total.toLocaleString('id-ID')}</strong></div>
                </div>
                <hr class="my-2">
                <div class="row mb-1">
                    <div class="col-8">Down Payment (50%):</div>
                    <div class="col-4 text-right"><span class="text-success"><strong>Rp ${dp.toLocaleString('id-ID')}</strong></span></div>
                </div>
                <div class="row mb-2">
                    <div class="col-8">Sisa Pembayaran:</div>
                    <div class="col-4 text-right"><span class="text-info">Rp ${sisa.toLocaleString('id-ID')}</span></div>
                </div>
                <hr class="my-2">
                <small class="text-muted">
                    <i class="fas fa-info-circle"></i> 
                    Bayar DP 50% untuk konfirmasi reservasi. Sisa pembayaran dilakukan di tempat saat datang.
                </small>
            </div>
        `;
        
        htmlContent += '</div>';
    }

    if (!htmlContent) {
        htmlContent = `
            <p class="text-muted text-center">
                <i class="fas fa-info-circle"></i><br>
                Silakan isi formulir reservasi di samping.<br>
                Detail pesanan akan tampil di sini.
            </p>
        `;
    }

    detailDiv.innerHTML = htmlContent;
    
    // Update hidden inputs untuk form submission
    updateHiddenInputs();
}

// Update hidden inputs
function updateHiddenInputs() {
    const hiddenContainer = document.getElementById('hiddenInputs');
    hiddenContainer.innerHTML = '';
    
    const validMenus = Object.values(selectedMenus).filter(menu => menu.quantity > 0);
    const total = validMenus.reduce((sum, menu) => sum + (menu.harga * menu.quantity), 0);
    
    // Add total pembayaran
    const totalInput = document.createElement('input');
    totalInput.type = 'hidden';
    totalInput.name = 'total_pembayaran';
    totalInput.value = total;
    hiddenContainer.appendChild(totalInput);
}

// Update submit button
function updateSubmitButton() {
    const submitBtn = document.getElementById('submitBtn');
    const validMenus = Object.values(selectedMenus).filter(menu => menu.quantity > 0);
    const formInputs = ['nama_pemesan', 'no_hp', 'tanggal_reservasi', 'meja_id', 'jam_reservasi'];
    
    const allFieldsFilled = formInputs.every(id => {
        const value = document.getElementById(id).value.trim();
        return value !== '';
    });
    const hasValidMenus = validMenus.length > 0;
    
    submitBtn.disabled = !(allFieldsFilled && hasValidMenus);
    
    // Update button text based on state
    if (submitBtn.disabled) {
        submitBtn.innerHTML = '<i class="fas fa-calendar-check"></i> Lengkapi Form';
    } else {
        submitBtn.innerHTML = '<i class="fas fa-calendar-check"></i> Booking Sekarang!';
    }
}

// FIXED: Enhanced validation and confirmation
function validateAndConfirm() {
    const validMenus = Object.values(selectedMenus).filter(menu => menu.quantity > 0);
    
    if (validMenus.length === 0) {
        alert('Harap pilih minimal 1 menu dengan jumlah yang valid!');
        return false;
    }
    
    // Validasi menu habis
    for (let menu of validMenus) {
        if (menu.stok === 'Habis') {
            alert(`Menu ${menu.nama} sudah habis! Silakan pilih menu lain.`);
            return false;
        }
    }
    
    // FIXED: Validasi tanggal dan jam yang lebih fleksibel
    const tanggal = document.getElementById('tanggal_reservasi').value;
    const jam = document.getElementById('jam_reservasi').value;
    const today = new Date();
    const selectedDate = new Date(tanggal);
    
    // FIXED: Validasi minimal 1 jam dari sekarang (bukan 2 jam)
    if (selectedDate.toDateString() === today.toDateString()) {
        const currentTime = today.getHours() * 60 + today.getMinutes();
        const selectedTime = parseInt(jam.split(':')[0]) * 60 + parseInt(jam.split(':')[1]);
        
        // FIXED: Minimal 1 jam dari sekarang (bukan 2 jam)
        if (selectedTime <= currentTime + 60) { // 1 jam = 60 menit
            alert('Untuk reservasi hari ini, minimal 1 jam dari sekarang!');
            return false;
        }
    }
    
    // Final confirmation
    const mejaText = document.getElementById('meja_id').selectedOptions[0].text;
    const tanggalText = new Date(tanggal).toLocaleDateString('id-ID');
    const total = validMenus.reduce((sum, menu) => sum + (menu.harga * menu.quantity), 0);
    
    const confirmMessage = `Konfirmasi Reservasi:
    
Meja: ${mejaText}
Tanggal: ${tanggalText}
Jam: ${jam} WIB
Total Menu: ${validMenus.length} item
Total Pembayaran: Rp ${total.toLocaleString('id-ID')}
DP yang harus dibayar: Rp ${(total * 0.5).toLocaleString('id-ID')}

Apakah data sudah benar?`;
    
    return confirm(confirmMessage);
}

// Real-time validation
function validatePhoneNumber() {
    const phoneInput = document.getElementById('no_hp');
    const phoneValue = phoneInput.value;
    
    // Remove non-digits
    const cleanPhone = phoneValue.replace(/\D/g, '');
    
    // Validate Indonesian phone format
    if (cleanPhone.length >= 10 && cleanPhone.length <= 13) {
        if (cleanPhone.startsWith('08') || cleanPhone.startsWith('628')) {
            phoneInput.classList.remove('is-invalid');
            phoneInput.classList.add('is-valid');
        } else {
            phoneInput.classList.add('is-invalid');
            phoneInput.classList.remove('is-valid');
        }
    } else {
        phoneInput.classList.add('is-invalid');
        phoneInput.classList.remove('is-valid');
    }
}

// Event listeners
document.addEventListener('DOMContentLoaded', function() {
    // Add CSRF token to meta tag untuk AJAX (jika diperlukan)
    if (!document.querySelector('meta[name="csrf-token"]')) {
        const meta = document.createElement('meta');
        meta.name = 'csrf-token';
        meta.content = '{{ csrf_token() }}';
        document.getElementsByTagName('head')[0].appendChild(meta);
    }
    
    // FIXED: Event listeners dengan penanganan yang tepat
    document.getElementById('nama_pemesan').addEventListener('input', updateSubmitButton);
    document.getElementById('nama_pemesan').addEventListener('change', updateDetailPesanan);
    
    document.getElementById('no_hp').addEventListener('input', function() {
        validatePhoneNumber();
        updateSubmitButton();
    });
    document.getElementById('no_hp').addEventListener('change', updateDetailPesanan);
    
    // FIXED: Meja dropdown - load time slots hanya ketika meja berubah
    document.getElementById('meja_id').addEventListener('change', function() {
        const tanggal = document.getElementById('tanggal_reservasi').value;
        if (this.value && tanggal) {
            loadAvailableTimeSlots(this.value, tanggal);
        }
        updateDetailPesanan();
        updateSubmitButton();
    });
    
    // FIXED: Tanggal - load time slots hanya ketika tanggal berubah
    document.getElementById('tanggal_reservasi').addEventListener('change', function() {
        const meja = document.getElementById('meja_id').value;
        if (this.value && meja) {
            loadAvailableTimeSlots(meja, this.value);
        }
        updateDetailPesanan();
        updateSubmitButton();
    });
    
    // Jam reservasi - JANGAN load time slots, hanya update detail
    document.getElementById('jam_reservasi').addEventListener('change', function() {
        updateDetailPesanan();
        updateSubmitButton();
    });
    
    // Initialize
    updateRemoveButtons();
    updateSubmitButton();
    
    // Console log untuk debugging
    console.log('✅ Form initialized successfully');
    console.log('📊 Menu data loaded:', Object.keys(menuData).length, 'menus');
});

// Prevent form submission on Enter in quantity inputs
document.addEventListener('keypress', function(e) {
    if (e.target.classList.contains('quantity-input') && e.key === 'Enter') {
        e.preventDefault();
        e.target.blur();
    }
});

// Debug function - dapat dihapus di production
function debugInfo() {
    console.log('=== DEBUG INFO ===');
    console.log('Menu Counter:', menuCounter);
    console.log('Selected Menus:', selectedMenus);
    console.log('Menu Data:', menuData);
    console.log('Menu Rows:', document.querySelectorAll('.menu-item-row').length);
    console.log('Jam Reservasi Value:', document.getElementById('jam_reservasi').value);
    console.log('Jam Reservasi Options:', document.getElementById('jam_reservasi').options.length);
}

// FIXED: Function khusus untuk reset jam ketika meja/tanggal kosong
function resetTimeSlots() {
    const jamSelect = document.getElementById('jam_reservasi');
    jamSelect.innerHTML = '<option value="">Pilih meja dan tanggal terlebih dahulu</option>';
    jamSelect.disabled = true;
    document.getElementById('timeslot-info').innerHTML = '';
}
</script>

@include('home.layouts.footer')