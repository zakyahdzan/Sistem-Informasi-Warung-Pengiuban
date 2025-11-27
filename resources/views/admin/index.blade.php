@extends('admin.layouts.main')

@section('title', 'Dashboard Admin')

@section('content')
    <div class="header bg-gradient-primary pb-8 pt-5 pt-md-8">
        <div class="container-fluid">
            <div class="header-body">
                <div class="row align-items-center py-4">
                    <div class="col-lg-6 col-7">
                        <h6 class="h2 text-white d-inline-block mb-0">Dashboard</h6>
                        <nav aria-label="breadcrumb" class="d-none d-md-inline-block ml-md-4">
                            <ol class="breadcrumb breadcrumb-links breadcrumb-dark">
                                <li class="breadcrumb-item"><a href="#"><i class="fas fa-home"></i></a></li>
                                <li class="breadcrumb-item active">Dashboard</li>
                            </ol>
                        </nav>
                    </div>
                    <div class="col-lg-6 col-5 text-right">
                        <button class="btn btn-sm btn-neutral" id="refreshDashboard">
                            <i class="fas fa-sync"></i> Refresh
                        </button>
                        <span class="text-white-50 ml-2" id="lastUpdate">
                            Update: {{ now()->format('H:i:s') }}
                        </span>
                    </div>
                </div>

                <!-- Main Stats Cards -->
                <div class="row">
                    <!-- Revenue Today -->
                    <div class="col-xl-3 col-lg-6">
                        <div class="card card-stats mb-4 mb-xl-0 stats-card" data-stat="revenue_today"
                            style="background-color: #ffffff; box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05); border-radius: 12px; color: #1f2937;">
                            <div class="card-body">
                                <div class="row">
                                    <div class="col">
                                        <h5 class="card-title text-uppercase text-muted mb-0">Revenue Hari Ini</h5>
                                        <div class="d-flex align-items-center">
                                            <span class="h2 font-weight-bold mb-0" id="revenue-today">
                                                Rp {{ number_format($stats['revenue_today'] ?? 0, 0, ',', '.') }}
                                            </span>
                                            <div class="growth-indicator ml-2" id="revenue-today-growth">
                                                @php
                                                    $revenueToday = $stats['revenue_today'] ?? 0;
                                                    $revenueYesterday = $stats['revenue_yesterday'] ?? 0;
                                                    $growth = $revenueToday > $revenueYesterday ? 'up' : 'down';
                                                    $percentage =
                                                        $revenueYesterday > 0
                                                            ? round(
                                                                (($revenueToday - $revenueYesterday) /
                                                                    $revenueYesterday) *
                                                                    100,
                                                                1,
                                                            )
                                                            : 0;
                                                @endphp
                                                <small class="text-{{ $growth == 'up' ? 'success' : 'danger' }}">
                                                    <i class="fas fa-arrow-{{ $growth }}"></i> {{ abs($percentage) }}%
                                                </small>
                                            </div>
                                        </div>
                                        <p class="mt-2 mb-0 text-muted text-sm">
                                            <span class="text-nowrap">vs kemarin: Rp
                                                {{ number_format($revenueYesterday, 0, ',', '.') }}</span>
                                        </p>
                                    </div>
                                    <div class="icon icon-shape bg-success text-white rounded-circle shadow icon-absolute">
                                        <i class="fas fa-money-bill-wave"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Revenue This Month -->
                    <div class="col-xl-3 col-lg-6">
                        <div class="card card-stats mb-4 mb-xl-0 stats-card" data-stat="revenue_month"
                            style="background-color: #ffffff; box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05); border-radius: 12px; color: #1f2937;">
                            <div class="card-body">
                                <div class="row">
                                    <div class="col">
                                        <h5 class="card-title text-uppercase text-muted mb-0">Revenue Bulan Ini</h5>
                                        <div class="d-flex align-items-center">
                                            <span class="h2 font-weight-bold mb-0" id="revenue-month">
                                                Rp {{ number_format($stats['revenue_month'] ?? 0, 0, ',', '.') }}
                                            </span>
                                            <div class="growth-indicator ml-2">
                                                @php
                                                    $growthValue =
                                                        is_array($growth) && isset($growth['revenue_growth'])
                                                            ? $growth['revenue_growth']
                                                            : 0;
                                                @endphp
                                                <small class="text-{{ $growthValue >= 0 ? 'success' : 'danger' }}">
                                                    <i class="fas fa-arrow-{{ $growthValue >= 0 ? 'up' : 'down' }}"></i>
                                                    {{ abs($growthValue) }}%
                                                </small>
                                            </div>
                                        </div>
                                        <p class="mt-2 mb-0 text-muted text-sm">
                                            <span class="text-nowrap">vs bulan lalu: Rp
                                                {{ number_format($stats['revenue_last_month'] ?? 0, 0, ',', '.') }}</span>
                                        </p>
                                    </div>
                                    <div class="icon icon-shape bg-warning text-white rounded-circle shadow icon-absolute">
                                        <i class="fas fa-chart-line"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Transactions Today -->
                    <div class="col-xl-3 col-lg-6">
                        <div class="card card-stats mb-4 mb-xl-0 stats-card" data-stat="transactions_today"
                            style="background-color: #ffffff; box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05); border-radius: 12px; color: #1f2937;">
                            <div class="card-body">
                                <div class="row">
                                    <div class="col">
                                        <h5 class="card-title text-uppercase text-muted mb-0">Reservasi Hari Ini</h5>
                                        <div class="d-flex align-items-center">
                                            <span class="h2 font-weight-bold mb-0" id="transactions-today">
                                                {{ $stats['transactions_today'] ?? 0 }}
                                            </span>
                                            <div class="growth-indicator ml-2">
                                                @php
                                                    $reservationGrowth =
                                                        is_array($growth) && isset($growth['reservation_growth'])
                                                            ? $growth['reservation_growth']
                                                            : 0;
                                                @endphp
                                                <small class="text-{{ $reservationGrowth >= 0 ? 'success' : 'danger' }}">
                                                    <i
                                                        class="fas fa-arrow-{{ $reservationGrowth >= 0 ? 'up' : 'down' }}"></i>
                                                    {{ abs($reservationGrowth) }}%
                                                </small>
                                            </div>
                                        </div>
                                        <p class="mt-2 mb-0 text-muted text-sm">
                                            <span class="text-nowrap">vs kemarin:
                                                {{ $stats['transactions_yesterday'] ?? 0 }} reservasi</span>
                                        </p>
                                    </div>
                                    <div class="icon icon-shape bg-info text-white rounded-circle shadow icon-absolute">
                                        <i class="fas fa-calendar-check"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Pending Actions -->
                    <div class="col-xl-3 col-lg-6">
                        <div class="card card-stats mb-4 mb-xl-0 stats-card" data-stat="pending_actions"
                            style="background-color: #ffffff; box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05); border-radius: 12px; color: #1f2937;">
                            <div class="card-body">
                                <div class="row">
                                    <div class="col">
                                        <h5 class="card-title text-uppercase text-muted mb-0">Perlu Tindakan</h5>
                                        <span class="h2 font-weight-bold mb-0" id="pending-actions">
                                            {{ ($stats['pending_reservations'] ?? 0) + ($stats['pending_payments'] ?? 0) }}
                                        </span>
                                        <p class="mt-2 mb-0 text-muted text-sm">
                                            <span class="text-warning">{{ $stats['pending_reservations'] ?? 0 }}
                                                menunggu</span> •
                                            <span class="text-danger">{{ $stats['pending_payments'] ?? 0 }} bayar</span>
                                        </p>
                                    </div>
                                    <div class="icon icon-shape bg-danger text-white rounded-circle shadow icon-absolute">
                                        <i class="fas fa-exclamation-triangle"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Secondary Stats -->
                <div class="row mt-4">
                    <div class="col-xl-2 col-md-4 col-6">
                        <div class="card card-stats mb-4 mb-xl-0"
                            style="background-color: #ffffff; box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05); border-radius: 12px; color: #1f2937;">
                            <div class="card-body py-3">
                                <div class="row">
                                    <div class="col">
                                        <h6 class="card-title text-uppercase text-muted mb-1">Total Reservasi</h6>
                                        <span
                                            class="h4 font-weight-bold mb-0">{{ $stats['total_reservations'] ?? 0 }}</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-xl-2 col-md-4 col-6">
                        <div class="card card-stats mb-4 mb-xl-0"
                            style="background-color: #ffffff; box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05); border-radius: 12px; color: #1f2937;">
                            <div class="card-body py-3">
                                <div class="row">
                                    <div class="col">
                                        <h6 class="card-title text-uppercase text-muted mb-1">Reservasi Besok</h6>
                                        <span
                                            class="h4 font-weight-bold mb-0">{{ $stats['reservations_tomorrow'] ?? 0 }}</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-xl-2 col-md-4 col-6">
                        <div class="card card-stats mb-4 mb-xl-0"
                            style="background-color: #ffffff; box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05); border-radius: 12px; color: #1f2937;">
                            <div class="card-body py-3">
                                <div class="row">
                                    <div class="col">
                                        <h6 class="card-title text-uppercase text-muted mb-1">Minggu Ini</h6>
                                        <span
                                            class="h4 font-weight-bold mb-0">{{ $stats['reservations_this_week'] ?? 0 }}</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-xl-2 col-md-4 col-6">
                        <div class="card card-stats mb-4 mb-xl-0"
                            style="background-color: #ffffff; box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05); border-radius: 12px; color: #1f2937;">
                            <div class="card-body py-3">
                                <div class="row">
                                    <div class="col">
                                        <h6 class="card-title text-uppercase text-muted mb-1">Diterima</h6>
                                        <span
                                            class="h4 font-weight-bold text-success mb-0">{{ $stats['confirmed_reservations'] ?? 0 }}</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-xl-2 col-md-4 col-6">
                        <div class="card card-stats mb-4 mb-xl-0"
                            style="background-color: #ffffff; box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05); border-radius: 12px; color: #1f2937;">
                            <div class="card-body py-3">
                                <div class="row">
                                    <div class="col">
                                        <h6 class="card-title text-uppercase text-muted mb-1">DP Paid</h6>
                                        <span
                                            class="h4 font-weight-bold text-info mb-0">{{ $stats['dp_payments'] ?? 0 }}</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-xl-2 col-md-4 col-6">
                        <div class="card card-stats mb-4 mb-xl-0"
                            style="background-color: #ffffff; box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05); border-radius: 12px; color: #1f2937;">
                            <div class="card-body py-3">
                                <div class="row">
                                    <div class="col">
                                        <h6 class="card-title text-uppercase text-muted mb-1">Lunas</h6>
                                        <span
                                            class="h4 font-weight-bold text-success mb-0">{{ $stats['full_payments'] ?? 0 }}</span>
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
            <!-- Revenue Chart -->
            <div class="col-xl-8">
                <div class="card shadow"
                    style="border-radius: 12px; box-shadow: 0 6px 16px rgba(0,0,0,0.04); background-color: #ffffff;">
                    <div class="card-header bg-transparent">
                        <div class="row align-items-center">
                            <div class="col">
                                <h6 class="text-uppercase text-light ls-1 mb-1">Overview</h6>
                                <h2 class="mb-0">Revenue Chart</h2>
                            </div>
                            <div class="col text-right">
                                <div class="btn-group btn-group-sm" role="group">
                                    <button type="button" class="btn btn-outline-primary active"
                                        onclick="loadChart('monthly')">
                                        Bulanan
                                    </button>
                                    <button type="button" class="btn btn-outline-primary" onclick="loadChart('daily')">
                                        7 Hari
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="card-body">
                        <div id="chart-revenue" style="height: 350px;"></div>
                    </div>
                </div>
            </div>

            <!-- Status Charts -->
            <div class="col-xl-4">
                <div class="card shadow"
                    style="border-radius: 12px; box-shadow: 0 6px 16px rgba(0,0,0,0.04); background-color: #ffffff;">
                    <div class="card-header bg-transparent">
                        <div class="row align-items-center">
                            <div class="col">
                                <h6 class="text-uppercase text-light ls-1 mb-1">Status</h6>
                                <h2 class="mb-0">Reservasi</h2>
                            </div>
                        </div>
                    </div>
                    <div class="card-body">
                        <div id="chart-status" style="height: 200px;"></div>

                         <div class="d-flex justify-content-center align-items-center mt-3 gap-4 flex-wrap">
                        <small class="d-flex align-items-center">
                            <span
                                style="width:12px;height:12px;background-color:#28a745;border-radius:2px;display:inline-block;margin-right:6px;"></span>
                            Diterima
                        </small>
                        <small class="d-flex align-items-center">
                            <span
                                style="width:12px;height:12px;background-color:#ffc107;border-radius:2px;display:inline-block;margin-right:6px;"></span>
                            Menunggu
                        </small>
                        <small class="d-flex align-items-center">
                            <span
                                style="width:12px;height:12px;background-color:#dc3545;border-radius:2px;display:inline-block;margin-right:6px;"></span>
                            Ditolak
                        </small>
                    </div>
                    </div>
                </div>

                <div class="card shadow"
                    style="border-radius: 12px; box-shadow: 0 6px 16px rgba(0,0,0,0.04); background-color: #ffffff;">
                    <div class="card-header bg-transparent">
                        <div class="row align-items-center">
                            <div class="col">
                                <h6 class="text-uppercase text-light ls-1 mb-1">Pembayaran</h6>
                                <h2 class="mb-0">Status</h2>
                            </div>
                        </div>
                    </div>
                    <div class="card-body">
                        <div id="chart-payment" style="height: 200px;"></div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row mt-4">
            <!-- Recent Reservations -->
            <div class="col-xl-6">
                <div class="card shadow"
                    style="background-color: #ffffff; border-radius: 12px; box-shadow: 0 4px 10px rgba(0,0,0,0.05);">
                    <div class="card-header border-0">
                        <div class="row align-items-center">
                            <div class="col">
                                <h3 class="mb-0" style="color: #1f2937;">Reservasi Terbaru</h3>
                            </div>
                            <div class="col text-right">
                                <a href="{{ route('reservations.index') }}" class="btn btn-sm btn-primary">Lihat
                                    Semua</a>
                            </div>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-flush align-items-center">
                                <thead class="thead-light">
                                    <tr>
                                        <th>Invoice</th>
                                        <th>Customer</th>
                                        <th>Tanggal</th>
                                        <th>Status</th>
                                        <th>Total</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @if (isset($recentData) &&
                                            is_array($recentData) &&
                                            isset($recentData['recent_reservations']) &&
                                            $recentData['recent_reservations']->count() > 0)
                                        @foreach ($recentData['recent_reservations'] as $reservation)
                                            <tr>
                                                <td>
                                                    <a href="{{ route('reservations.show', $reservation->id) }}"
                                                        class="font-weight-bold text-primary">
                                                        {{ $reservation->kode_invoice ?? 'N/A' }}
                                                    </a>
                                                </td>
                                                <td>
                                                    <div>
                                                        <span
                                                            class="font-weight-bold">{{ $reservation->nama_pemesan ?? 'N/A' }}</span>
                                                        <br><small
                                                            class="text-muted">{{ $reservation->no_hp ?? 'N/A' }}</small>
                                                    </div>
                                                </td>
                                                <td>
                                                    <span
                                                        class="text-sm">{{ $reservation->tanggal_reservasi ? $reservation->tanggal_reservasi->format('d/m/Y') : 'N/A' }}</span>
                                                    <br><small
                                                        class="text-muted">{{ $reservation->jam_reservasi ?? 'N/A' }}</small>
                                                </td>
                                                <td>
                                                    @if ($reservation->status == 'Menunggu')
                                                        <span class="badge badge-warning">Menunggu</span>
                                                    @elseif($reservation->status == 'Diterima')
                                                        <span class="badge badge-success">Diterima</span>
                                                    @else
                                                        <span class="badge badge-danger">Ditolak</span>
                                                    @endif
                                                </td>
                                                <td class="font-weight-bold">
                                                    Rp
                                                    {{ number_format($reservation->total_pembayaran ?? 0, 0, ',', '.') }}
                                                </td>
                                            </tr>
                                        @endforeach
                                    @else
                                        <tr>
                                            <td colspan="5" class="text-center py-4">
                                                <i class="fas fa-calendar-times fa-2x text-muted mb-2"></i>
                                                <p class="text-muted">Belum ada reservasi</p>
                                            </td>
                                        </tr>
                                    @endif
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Upcoming Reservations -->
            <div class="col-xl-6">
                <div class="card shadow"
                    style="background-color: #ffffff; border-radius: 12px; box-shadow: 0 4px 10px rgba(0,0,0,0.05);">
                    <div class="card-header border-0">
                        <div class="row align-items-center">
                            <div class="col">
                                <h3 class="mb-0" style="color: #1f2937;">Reservasi Mendatang</h3>
                            </div>
                            <div class="col text-right">
                                <a href="{{ route('reservations.index', ['status' => 'Diterima']) }}"
                                    class="btn btn-sm btn-success">Lihat Semua</a>
                            </div>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-flush align-items-center">
                                <thead class="thead-light">
                                    <tr>
                                        <th>Customer</th>
                                        <th>Tanggal & Waktu</th>
                                        <th>Meja</th>
                                        <th>Tamu</th>
                                        <th>Status Bayar</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @if (isset($recentData) &&
                                            is_array($recentData) &&
                                            isset($recentData['upcoming_reservations']) &&
                                            $recentData['upcoming_reservations']->count() > 0)
                                        @foreach ($recentData['upcoming_reservations'] as $reservation)
                                            <tr>
                                                <td>
                                                    <div>
                                                        <a href="{{ route('reservations.show', $reservation->id) }}"
                                                            class="font-weight-bold text-primary">
                                                            {{ $reservation->nama_pemesan ?? 'N/A' }}
                                                        </a>
                                                        <br><small
                                                            class="text-muted">{{ $reservation->kode_invoice ?? 'N/A' }}</small>
                                                    </div>
                                                </td>
                                                <td>
                                                    <div>
                                                        <span
                                                            class="font-weight-bold">{{ $reservation->tanggal_reservasi ? $reservation->tanggal_reservasi->format('d M Y') : 'N/A' }}</span>
                                                        <br><small
                                                            class="text-info">{{ $reservation->jam_reservasi ?? 'N/A' }}</small>
                                                    </div>
                                                </td>
                                                <td>
                                                    <span class="badge badge-primary">Meja
                                                        {{ optional($reservation->meja)->nomor_meja ?? 'N/A' }}</span>
                                                </td>
                                                <td class="text-center">
                                                    <span
                                                        class="font-weight-bold">{{ $reservation->jumlah_orang ?? 0 }}</span>
                                                </td>
                                                <td>
                                                    @if ($reservation->status_pembayaran == 'belum bayar')
                                                        <span class="badge badge-danger">Belum Bayar</span>
                                                    @elseif($reservation->status_pembayaran == 'dp')
                                                        <span class="badge badge-info">DP</span>
                                                    @else
                                                        <span class="badge badge-success">Lunas</span>
                                                    @endif
                                                </td>
                                            </tr>
                                        @endforeach
                                    @else
                                        <tr>
                                            <td colspan="5" class="text-center py-4">
                                                <i class="fas fa-calendar-check fa-2x text-muted mb-2"></i>
                                                <p class="text-muted">Tidak ada reservasi mendatang</p>
                                            </td>
                                        </tr>
                                    @endif
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Top Performers -->
        <div class="row mt-4">
            <!-- Top Tables -->
            <div class="col-xl-4">
                <div class="card shadow"
                    style="border-radius: 12px; box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05); background: #fff;">
                    <div class="card-header border-0">
                        <h3 class="mb-0">Meja Terpopuler</h3>
                        <p class="text-sm text-muted">Bulan ini</p>
                    </div>
                    <div class="card-body">
                        @if (isset($topPerformers) &&
                                is_array($topPerformers) &&
                                isset($topPerformers['top_tables']) &&
                                $topPerformers['top_tables']->count() > 0)
                            @php $maxReservations = $topPerformers['top_tables']->first()->total_reservations ?? 1; @endphp
                            @foreach ($topPerformers['top_tables'] as $index => $table)
                                <div class="row align-items-center mb-3">
                                    <div class="col-auto">
                                        <span
                                            class="badge badge-{{ $index == 0 ? 'primary' : ($index == 1 ? 'info' : 'secondary') }} badge-pill">
                                            #{{ $index + 1 }}
                                        </span>
                                    </div>
                                    <div class="col">
                                        <h6 class="mb-0">Meja {{ optional($table->meja)->nomor_meja ?? 'N/A' }}</h6>
                                        <small class="text-muted">{{ $table->total_reservations ?? 0 }} reservasi</small>
                                    </div>
                                    <div class="col-auto">
                                        <div class="progress" style="width: 60px; height: 6px;">
                                            <div class="progress-bar bg-primary"
                                                style="width: {{ (($table->total_reservations ?? 0) / $maxReservations) * 100 }}%">
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        @else
                            <p class="text-center text-muted">Belum ada data</p>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Top Menus -->
            <div class="col-xl-4">
                <div class="card shadow"
                    style="border-radius: 12px; box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05); background: #fff;">
                    <div class="card-header border-0">
                        <h3 class="mb-0">Menu Terpopuler</h3>
                        <p class="text-sm text-muted">Bulan ini</p>
                    </div>
                    <div class="card-body">
                        @if (isset($topPerformers) &&
                                is_array($topPerformers) &&
                                isset($topPerformers['top_menus']) &&
                                $topPerformers['top_menus']->count() > 0)
                            @php $maxOrdered = $topPerformers['top_menus']->first()->total_ordered ?? 1; @endphp
                            @foreach ($topPerformers['top_menus'] as $index => $item)
                                <div class="row align-items-center mb-3">
                                    <div class="col-auto">
                                        <span
                                            class="badge badge-{{ $index == 0 ? 'warning' : ($index == 1 ? 'info' : 'secondary') }} badge-pill">
                                            #{{ $index + 1 }}
                                        </span>
                                    </div>
                                    <div class="col">
                                        <h6 class="mb-0">
                                            {{ optional($item->menu)->nama_menu ?? 'Menu tidak ditemukan' }}
                                        </h6>
                                        <small class="text-muted">{{ $item->total_ordered ?? 0 }} porsi</small>
                                    </div>
                                    <div class="col-auto">
                                        <div class="progress" style="width: 60px; height: 6px;">
                                            <div class="progress-bar bg-warning"
                                                style="width: {{ (($item->total_ordered ?? 0) / $maxOrdered) * 100 }}%">
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        @else
                            <p class="text-center text-muted">Belum ada data</p>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Busiest Times -->
            <div class="col-xl-4">
                <div class="card shadow"
                    style="border-radius: 12px; box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05); background: #fff;">
                    <div class="card-header border-0">
                        <h3 class="mb-0">Jam Tersibuk</h3>
                        <p class="text-sm text-muted">Bulan ini</p>
                    </div>
                    <div class="card-body">
                        @if (isset($topPerformers) &&
                                is_array($topPerformers) &&
                                isset($topPerformers['busiest_times']) &&
                                $topPerformers['busiest_times']->count() > 0)
                            @php $maxTotal = $topPerformers['busiest_times']->first()->total ?? 1; @endphp
                            @foreach ($topPerformers['busiest_times'] as $index => $time)
                                <div class="row align-items-center mb-3">
                                    <div class="col-auto">
                                        <span
                                            class="badge badge-{{ $index == 0 ? 'success' : ($index == 1 ? 'info' : 'secondary') }} badge-pill">
                                            #{{ $index + 1 }}
                                        </span>
                                    </div>
                                    <div class="col">
                                        <h6 class="mb-0">{{ $time->jam_reservasi ?? 'N/A' }}</h6>
                                        <small class="text-muted">{{ $time->total ?? 0 }} reservasi</small>
                                    </div>
                                    <div class="col-auto">
                                        <div class="progress" style="width: 60px; height: 6px;">
                                            <div class="progress-bar bg-success"
                                                style="width: {{ (($time->total ?? 0) / $maxTotal) * 100 }}%"></div>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        @else
                            <p class="text-center text-muted">Belum ada data</p>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        <!-- Pending Verifications -->
        @if (isset($recentData) &&
                is_array($recentData) &&
                isset($recentData['pending_verifications']) &&
                $recentData['pending_verifications']->count() > 0)
            <div class="row mt-4">
                <div class="col-12">
                    <div class="card shadow" style="border-left: 5px solid #f59e0b; border-radius: 10px;">
                        <div class="card-header" style="background-color: #fef3c7; border-radius: 10px 10px 0 0;">
                            <div class="row align-items-center">
                                <div class="col">
                                    <h3 class="mb-0" style="color: #92400e; font-weight: 600;">
                                        <i class="fas fa-exclamation-triangle"></i>
                                        Menunggu Verifikasi Pembayaran
                                    </h3>
                                </div>
                                <div class="col text-right">
                                    <a href="{{ route('reservations.index', ['status_pembayaran' => 'belum bayar']) }}"
                                        class="btn btn-sm btn-outline-warning" Verifikasi Semua </a>
                                </div>
                            </div>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                @foreach ($recentData['pending_verifications'] as $reservation)
                                    <div class="col-md-4 mb-3">
                                        <div class="card" style="border-left: 4px solid #f59e0b; border-radius: 8px;">
                                            <div class="card-body">
                                                <div class="d-flex justify-content-between align-items-center">
                                                    <div>
                                                        <h6 class="mb-1">{{ $reservation->kode_invoice ?? 'N/A' }}</h6>
                                                        <p class="mb-1">{{ $reservation->nama_pemesan ?? 'N/A' }}</p>
                                                        <small class="text-muted">Rp
                                                            {{ number_format($reservation->total_pembayaran ?? 0, 0, ',', '.') }}</small>
                                                    </div>
                                                    <div>
                                                        <a href="{{ route('reservations.show', $reservation->id) }}"
                                                            class="btn btn-sm"
                                                            style="background-color: #f59e0b; color: white;" <i
                                                            class="fas fa-eye"></i>
                                                        </a>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @endif
    </div>

@endsection

@push('scripts')
    <script>
        $(document).ready(function() {
            console.log('✅ Dashboard loaded');

            // Initialize charts
            initializeCharts();

            // Auto refresh every 30 seconds
            setInterval(refreshDashboard, 30000);

            // Refresh button click
            $('#refreshDashboard').click(function() {
                refreshDashboard();
            });
        });

        // Initialize all charts
        function initializeCharts() {
            loadChart('monthly');
            loadStatusChart();
            loadPaymentChart();
        }

        // Load revenue chart
        function loadChart(type) {
            // Update active button
            $('.btn-group .btn').removeClass('active');
            $(`button[onclick="loadChart('${type}')"]`).addClass('active');

            $.ajax({
                url: '{{ route('admin.chart-data') }}',
                data: {
                    type: type
                },
                success: function(response) {
                    if (response.success) {
                        renderRevenueChart(response.data, type);
                    }
                },
                error: function() {
                    console.log('Error loading chart data');
                    $('#chart-revenue').html(
                        '<div class="text-center text-muted p-4">Gagal memuat data chart</div>');
                }
            });
        }

        // Render revenue chart
        function renderRevenueChart(data, type) {
            try {
                Highcharts.chart('chart-revenue', {
                    chart: {
                        type: 'line',
                        backgroundColor: 'transparent'
                    },
                    title: {
                        text: type === 'monthly' ? 'Revenue Bulanan {{ date('Y') }}' :
                            'Revenue 7 Hari Terakhir',
                        style: {
                            color: '#525f7f'
                        }
                    },
                    xAxis: {
                        categories: data.map(item => type === 'monthly' ? item.month : item.date),
                        labels: {
                            style: {
                                color: '#8898aa'
                            }
                        }
                    },
                    yAxis: {
                        title: {
                            text: 'Revenue (Rp)',
                            style: {
                                color: '#8898aa'
                            }
                        },
                        labels: {
                            style: {
                                color: '#8898aa'
                            },
                            formatter: function() {
                                return 'Rp ' + Highcharts.numberFormat(this.value, 0, ',', '.');
                            }
                        }
                    },
                    tooltip: {
                        formatter: function() {
                            return '<b>' + this.x + '</b><br>' +
                                'Revenue: Rp ' + Highcharts.numberFormat(this.y, 0, ',', '.');
                        }
                    },
                    plotOptions: {
                        line: {
                            dataLabels: {
                                enabled: false
                            },
                            enableMouseTracking: true
                        }
                    },
                    colors: ['#5e72e4'],
                    series: [{
                        name: 'Revenue',
                        data: data.map(item => item.revenue || 0)
                    }],
                    credits: {
                        enabled: false
                    },
                    legend: {
                        enabled: false
                    }
                });
            } catch (error) {
                console.error('Error rendering revenue chart:', error);
                $('#chart-revenue').html('<div class="text-center text-muted p-4">Error rendering chart</div>');
            }
        }

        // Load status chart
        function loadStatusChart() {
            try {
                const statusData = @json($chartData['reservation_status'] ?? []);

                if (statusData.length === 0) {
                    $('#chart-status').html('<div class="text-center text-muted p-4">Tidak ada data</div>');
                    return;
                }

                Highcharts.chart('chart-status', {
                    chart: {
                        type: 'pie',
                        backgroundColor: 'transparent'
                    },
                    title: {
                        text: null
                    },
                    plotOptions: {
                        pie: {
                            allowPointSelect: true,
                            cursor: 'pointer',
                            dataLabels: {
                                enabled: true,
                                format: '<b>{point.name}</b>: {point.percentage:.1f} %'
                            },
                            showInLegend: false
                        }
                    },
                    colors: statusData.map(item => item.color),
                    series: [{
                        name: 'Reservasi',
                        colorByPoint: true,
                        data: statusData.map(item => ({
                            name: item.name,
                            y: item.value || 0,
                            color: item.color
                        }))
                    }],
                    credits: {
                        enabled: false
                    }
                });
            } catch (error) {
                console.error('Error loading status chart:', error);
                $('#chart-status').html('<div class="text-center text-muted p-4">Error loading chart</div>');
            }
        }

        // Load payment chart
        function loadPaymentChart() {
            try {
                const paymentData = @json($chartData['payment_status'] ?? []);

                if (paymentData.length === 0) {
                    $('#chart-payment').html('<div class="text-center text-muted p-4">Tidak ada data</div>');
                    return;
                }

                Highcharts.chart('chart-payment', {
                    chart: {
                        type: 'pie',
                        backgroundColor: 'transparent'
                    },
                    title: {
                        text: null
                    },
                    plotOptions: {
                        pie: {
                            allowPointSelect: true,
                            cursor: 'pointer',
                            dataLabels: {
                                enabled: true,
                                format: '<b>{point.name}</b>: {point.percentage:.1f} %'
                            },
                            showInLegend: false,
                            innerSize: '60%'
                        }
                    },
                    colors: paymentData.map(item => item.color),
                    series: [{
                        name: 'Pembayaran',
                        colorByPoint: true,
                        data: paymentData.map(item => ({
                            name: item.name,
                            y: item.value || 0,
                            color: item.color
                        }))
                    }],
                    credits: {
                        enabled: false
                    }
                });
            } catch (error) {
                console.error('Error loading payment chart:', error);
                $('#chart-payment').html('<div class="text-center text-muted p-4">Error loading chart</div>');
            }
        }

        // Refresh dashboard data
        function refreshDashboard() {
            $('#refreshDashboard').find('i').addClass('fa-spin');

            $.ajax({
                url: '{{ route('admin.dashboard-stats') }}',
                success: function(response) {
                    if (response.success) {
                        updateStats(response.data);
                        updateLastUpdateTime();
                        showNotification('Dashboard berhasil diperbarui', 'success');
                    }
                },
                error: function() {
                    console.log('Error refreshing dashboard');
                    showNotification('Gagal memperbarui dashboard', 'error');
                },
                complete: function() {
                    $('#refreshDashboard').find('i').removeClass('fa-spin');
                }
            });
        }

        // Update stats display
        function updateStats(data) {
            $('#revenue-today').text('Rp ' + formatNumber(data.revenue_today || 0));
            $('#revenue-month').text('Rp ' + formatNumber(data.revenue_month || 0));
            $('#transactions-today').text(data.transactions_today || 0);
            $('#pending-actions').text((data.pending_reservations || 0) + (data.pending_payments || 0));
        }

        // Update last update time
        function updateLastUpdateTime() {
            const now = new Date();
            const timeString = now.toTimeString().split(' ')[0];
            $('#lastUpdate').text('Update: ' + timeString);
        }

        // Format number with thousand separators
        function formatNumber(num) {
            return num.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ".");
        }

        // Show notification
        function showNotification(message, type = 'info') {
            const alertClass = {
                'success': 'alert-success',
                'error': 'alert-danger',
                'warning': 'alert-warning',
                'info': 'alert-info'
            };

            const notification = $(`
        <div class="alert ${alertClass[type]} alert-dismissible fade show notification-toast" 
             style="position: fixed; top: 20px; right: 20px; z-index: 9999; min-width: 350px; max-width: 500px; box-shadow: 0 4px 6px rgba(0,0,0,0.1);">
            <span class="alert-text">${message}</span>
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
    `);

            $('body').append(notification);

            // Auto remove after 3 seconds
            setTimeout(function() {
                notification.fadeOut(500, function() {
                    $(this).remove();
                });
            }, 3000);
        }

        // Stats card hover effects
        $('.stats-card').hover(
            function() {
                $(this).addClass('shadow-lg').css('transform', 'translateY(-5px)');
            },
            function() {
                $(this).removeClass('shadow-lg').css('transform', 'translateY(0)');
            }
        );

        // Error handling for missing Highcharts
        if (typeof Highcharts === 'undefined') {
            console.error('Highcharts library not loaded');
            $('#chart-revenue, #chart-status, #chart-payment').html(
                '<div class="text-center text-muted p-4">Chart library tidak ditemukan</div>');
        }
    </script>
@endpush

@push('styles')
    <style>
        .icon-absolute {
            position: absolute;
            top: 1.25rem;
            right: 1.25rem;
            z-index: 1;
        }

        .card-stats {
            position: relative;
        }

        .stats-card {
            transition: all 0.3s ease;
            cursor: pointer;
            border: none;
            border-radius: 10px;
        }

        .stats-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 35px rgba(50, 50, 93, 0.1), 0 5px 15px rgba(0, 0, 0, 0.07) !important;
        }

        .growth-indicator {
            font-size: 0.75rem;
        }

        .card-stats .card-body {
            padding: 1.5rem;
        }

        .icon-shape {
            width: 48px;
            height: 48px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .border-left {
            border-left: 4px solid #ffc107 !important;
        }

        .progress {
            border-radius: 3px;
            background-color: #e9ecef;
        }

        .table-flush td {
            border-top: 1px solid #e9ecef;
            padding: 0.75rem;
        }

        .table-flush thead th {
            border-bottom: 1px solid #e9ecef;
            font-weight: 600;
            text-transform: uppercase;
            font-size: 0.65rem;
            letter-spacing: 0.5px;
        }

        .badge-pill {
            min-width: 24px;
            height: 24px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 0.7rem;
        }

        .card {
            border: none;
            border-radius: 10px;
            box-shadow: 0 0 2rem 0 rgba(136, 152, 170, 0.15);
        }

        .card-header {
            border-bottom: 1px solid rgba(0, 0, 0, 0.05);
            border-radius: 10px 10px 0 0 !important;
        }

        /* Animation for stats cards */
        @keyframes pulse {
            0% {
                transform: scale(1);
            }

            50% {
                transform: scale(1.02);
            }

            100% {
                transform: scale(1);
            }
        }

        .stats-card.updated {
            animation: pulse 0.6s ease-in-out;
        }

        /* Chart container styling */
        #chart-revenue,
        #chart-status,
        #chart-payment {
            min-height: 200px;
        }

        /* Loading states */
        .loading {
            opacity: 0.6;
            pointer-events: none;
        }

        /* Status indicators */
        .text-up {
            color: #28a745 !important;
        }

        .text-down {
            color: #dc3545 !important;
        }

        /* Notification toast */
        .notification-toast {
            animation: slideInRight 0.3s ease-in-out;
            border: none;
            border-radius: 10px;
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

        /* Custom scrollbar for tables */
        .table-responsive::-webkit-scrollbar {
            height: 6px;
        }

        .table-responsive::-webkit-scrollbar-track {
            background: #f1f1f1;
            border-radius: 3px;
        }

        .table-responsive::-webkit-scrollbar-thumb {
            background: #c1c1c1;
            border-radius: 3px;
        }

        .table-responsive::-webkit-scrollbar-thumb:hover {
            background: #a8a8a8;
        }

        /* Responsive adjustments */
        @media (max-width: 768px) {
            .stats-card .h2 {
                font-size: 1.5rem;
            }

            .card-stats .card-body {
                padding: 1rem;
            }

            .growth-indicator {
                display: block;
                margin-top: 0.25rem;
                margin-left: 0 !important;
            }

            .col-xl-2.col-md-4.col-6 {
                margin-bottom: 1rem;
            }

            .notification-toast {
                min-width: 300px;
                left: 10px;
                right: 10px;
                width: auto;
            }

            .btn-group {
                flex-direction: column;
            }

            .btn-group .btn {
                margin-bottom: 0.25rem;
            }
        }

        /* Dark mode support */
        @media (prefers-color-scheme: dark) {
            .card {
                background-color: #1e1e2e;
                color: #cdd6f4;
            }

            .text-muted {
                color: #9399b2 !important;
            }
        }

        /* Print styles */
        @media print {

            .btn,
            .dropdown,
            .pagination {
                display: none !important;
            }

            .card {
                break-inside: avoid;
                box-shadow: none;
                border: 1px solid #dee2e6;
            }
        }
    </style>
@endpush
