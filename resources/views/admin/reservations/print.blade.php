<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Invoice {{ $reservation->kode_invoice }}</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 20px;
            background: white;
            color: #333;
        }
        
        .invoice-container {
            max-width: 800px;
            margin: 0 auto;
            background: white;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
            border-radius: 8px;
            overflow: hidden;
        }
        
        .invoice-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 30px;
            text-align: center;
        }
        
        .invoice-header h1 {
            margin: 0;
            font-size: 2.5em;
            font-weight: bold;
        }
        
        .invoice-header p {
            margin: 10px 0 0 0;
            font-size: 1.1em;
            opacity: 0.9;
        }
        
        .invoice-body {
            padding: 30px;
        }
        
        .invoice-info {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 30px;
            margin-bottom: 30px;
        }
        
        .info-section h3 {
            margin: 0 0 10px 0;
            color: #667eea;
            font-size: 1.2em;
            border-bottom: 2px solid #eee;
            padding-bottom: 5px;
        }
        
        .info-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 8px;
            padding: 5px 0;
        }
        
        .info-row:nth-child(even) {
            background: #f8f9fa;
            margin: 0 -10px;
            padding: 5px 10px;
        }
        
        .info-label {
            font-weight: bold;
            color: #555;
        }
        
        .info-value {
            color: #333;
        }
        
        .status-badge {
            display: inline-block;
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 0.9em;
            font-weight: bold;
        }
        
        .status-menunggu {
            background: #fff3cd;
            color: #856404;
        }
        
        .status-diterima {
            background: #d4edda;
            color: #155724;
        }
        
        .status-ditolak {
            background: #f8d7da;
            color: #721c24;
        }
        
        .status-belum-bayar {
            background: #f8d7da;
            color: #721c24;
        }
        
        .status-dp {
            background: #d1ecf1;
            color: #0c5460;
        }
        
        .status-lunas {
            background: #d4edda;
            color: #155724;
        }
        
        .menu-table {
            width: 100%;
            border-collapse: collapse;
            margin: 20px 0;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
            border-radius: 8px;
            overflow: hidden;
        }
        
        .menu-table th {
            background: #667eea;
            color: white;
            padding: 15px;
            text-align: left;
            font-weight: bold;
        }
        
        .menu-table td {
            padding: 12px 15px;
            border-bottom: 1px solid #eee;
        }
        
        .menu-table tr:nth-child(even) {
            background: #f8f9fa;
        }
        
        .menu-table tr:hover {
            background: #e9ecef;
        }
        
        .text-center {
            text-align: center;
        }
        
        .text-right {
            text-align: right;
        }
        
        .font-weight-bold {
            font-weight: bold;
        }
        
        .payment-summary {
            background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
            padding: 20px;
            border-radius: 8px;
            margin: 20px 0;
            border-left: 4px solid #667eea;
        }
        
        .payment-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 10px;
            padding: 5px 0;
        }
        
        .payment-row.total {
            border-top: 2px solid #667eea;
            margin-top: 15px;
            padding-top: 15px;
            font-size: 1.2em;
            font-weight: bold;
            color: #667eea;
        }
        
        .notes-section {
            background: #fff3cd;
            padding: 15px;
            border-radius: 8px;
            margin: 20px 0;
            border-left: 4px solid #ffc107;
        }
        
        .notes-section h4 {
            margin: 0 0 10px 0;
            color: #856404;
        }
        
        .footer {
            text-align: center;
            margin-top: 30px;
            padding-top: 20px;
            border-top: 2px solid #eee;
            color: #666;
        }
        
        .footer p {
            margin: 5px 0;
        }
        
        @media print {
            body {
                padding: 0;
            }
            
            .invoice-container {
                box-shadow: none;
                max-width: none;
            }
            
            .no-print {
                display: none;
            }
        }
        
        .print-button {
            position: fixed;
            top: 20px;
            right: 20px;
            background: #667eea;
            color: white;
            border: none;
            padding: 12px 20px;
            border-radius: 25px;
            cursor: pointer;
            font-size: 14px;
            font-weight: bold;
            box-shadow: 0 4px 12px rgba(102, 126, 234, 0.3);
            transition: all 0.3s ease;
        }
        
        .print-button:hover {
            background: #5a67d8;
            transform: translateY(-2px);
            box-shadow: 0 6px 16px rgba(102, 126, 234, 0.4);
        }
    </style>
</head>
<body>
    <button class="print-button no-print" onclick="window.print()">
        🖨️ Print Invoice
    </button>

    <div class="invoice-container">
        <!-- Header -->
        <div class="invoice-header">
            <h1>INVOICE RESERVASI</h1>
            <p>{{ $reservation->kode_invoice }}</p>
        </div>

        <!-- Body -->
        <div class="invoice-body">
            <!-- Invoice Information -->
            <div class="invoice-info">
                <!-- Customer Info -->
                <div class="info-section">
                    <h3>Informasi Customer</h3>
                    <div class="info-row">
                        <span class="info-label">Nama Pemesan:</span>
                        <span class="info-value">{{ $reservation->nama_pemesan }}</span>
                    </div>
                    <div class="info-row">
                        <span class="info-label">No. HP:</span>
                        <span class="info-value">{{ $reservation->no_hp }}</span>
                    </div>
                    <div class="info-row">
                        <span class="info-label">Tanggal Pesan:</span>
                        <span class="info-value">{{ $reservation->created_at->format('d F Y, H:i') }} WIB</span>
                    </div>
                </div>

                <!-- Reservation Info -->
                <div class="info-section">
                    <h3>Detail Reservasi</h3>
                    <div class="info-row">
                        <span class="info-label">Tanggal:</span>
                        <span class="info-value">{{ $reservation->tanggal_reservasi->format('d F Y') }}</span>
                    </div>
                    <div class="info-row">
                        <span class="info-label">Waktu:</span>
                        <span class="info-value">{{ $reservation->jam_reservasi }} WIB</span>
                    </div>
                    <div class="info-row">
                        <span class="info-label">Meja:</span>
                        <span class="info-value">Meja {{ $reservation->meja->nomor_meja ?? 'N/A' }}</span>
                    </div>
                    <div class="info-row">
                        <span class="info-label">Jumlah Tamu:</span>
                        <span class="info-value">{{ $reservation->jumlah_orang }} orang</span>
                    </div>
                </div>
            </div>

            <!-- Status Information -->
            <div class="invoice-info">
                <div class="info-section">
                    <h3>Status Reservasi</h3>
                    <div class="info-row">
                        <span class="info-label">Status:</span>
                        <span class="info-value">
                            @if ($reservation->status == 'Menunggu')
                                <span class="status-badge status-menunggu">Menunggu Konfirmasi</span>
                            @elseif ($reservation->status == 'Diterima')
                                <span class="status-badge status-diterima">Diterima</span>
                            @else
                                <span class="status-badge status-ditolak">Ditolak</span>
                            @endif
                        </span>
                    </div>
                </div>

                <div class="info-section">
                    <h3>Status Pembayaran</h3>
                    <div class="info-row">
                        <span class="info-label">Pembayaran:</span>
                        <span class="info-value">
                            @if ($reservation->status_pembayaran == 'belum bayar')
                                <span class="status-badge status-belum-bayar">Belum Bayar DP</span>
                            @elseif ($reservation->status_pembayaran == 'dp')
                                <span class="status-badge status-dp">DP Sudah Dibayar</span>
                            @else
                                <span class="status-badge status-lunas">Lunas</span>
                            @endif
                        </span>
                    </div>
                </div>
            </div>

            <!-- Menu Orders -->
            @if($reservation->menus && $reservation->menus->count() > 0)
                <h3 style="color: #667eea; margin-top: 30px;">Menu Pesanan</h3>
                <table class="menu-table">
                    <thead>
                        <tr>
                            <th>Menu</th>
                            <th>Kategori</th>
                            <th class="text-center">Qty</th>
                            <th class="text-right">Harga Satuan</th>
                            <th class="text-right">Subtotal</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($reservation->menus as $menu)
                            <tr>
                                <td>
                                    <strong>{{ $menu->nama_menu }}</strong>
                                    @if($menu->detail_menu)
                                        <br><small style="color: #666;">{{ Str::limit($menu->detail_menu, 50) }}</small>
                                    @endif
                                </td>
                                <td>{{ $menu->kategori }}</td>
                                <td class="text-center">{{ $menu->pivot->jumlah }}x</td>
                                <td class="text-right">Rp {{ number_format($menu->pivot->harga_saat_pesan, 0, ',', '.') }}</td>
                                <td class="text-right font-weight-bold">Rp {{ number_format($menu->pivot->jumlah * $menu->pivot->harga_saat_pesan, 0, ',', '.') }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            @endif

            <!-- Payment Summary -->
            <div class="payment-summary">
                <h3 style="margin: 0 0 15px 0; color: #667eea;">Ringkasan Pembayaran</h3>
                <div class="payment-row">
                    <span>Total Pembayaran:</span>
                    <span>Rp {{ number_format($reservation->total_pembayaran, 0, ',', '.') }}</span>
                </div>
                <div class="payment-row">
                    <span>Down Payment (50%):</span>
                    <span>Rp {{ number_format($reservation->jumlah_dp ?? ($reservation->total_pembayaran * 0.5), 0, ',', '.') }}</span>
                </div>
                <div class="payment-row">
                    <span>Sisa Pembayaran:</span>
                    <span>Rp {{ number_format(($reservation->total_pembayaran - ($reservation->jumlah_dp ?? ($reservation->total_pembayaran * 0.5))), 0, ',', '.') }}</span>
                </div>
                <div class="payment-row total">
                    <span>STATUS:</span>
                    <span>{{ strtoupper($reservation->status_pembayaran) }}</span>
                </div>
            </div>

            <!-- Notes -->
            @if ($reservation->catatan || $reservation->catatan_admin)
                <div class="notes-section">
                    <h4>Catatan</h4>
                    @if ($reservation->catatan)
                        <p><strong>Customer:</strong> {{ $reservation->catatan }}</p>
                    @endif
                    @if ($reservation->catatan_admin)
                        <p><strong>Admin:</strong> {{ $reservation->catatan_admin }}</p>
                    @endif
                </div>
            @endif

            <!-- Footer -->
            <div class="footer">
                <p><strong>Terima kasih atas kepercayaan Anda!</strong></p>
                <p>Invoice ini dicetak pada {{ now()->format('d F Y, H:i') }} WIB</p>
                <p style="font-size: 0.9em; color: #999;">
                    Untuk informasi lebih lanjut, silakan hubungi customer service kami.
                </p>
            </div>
        </div>
    </div>

    <script>
        // Auto print when page loads (optional)
        // window.onload = function() {
        //     window.print();
        // }
        
        // Print function
        function printInvoice() {
            window.print();
        }
        
        // Close window after printing (optional)
        window.onafterprint = function() {
            // window.close();
        }
    </script>
</body>
</html>