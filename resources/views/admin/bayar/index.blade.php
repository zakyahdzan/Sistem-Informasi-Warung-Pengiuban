@extends('admin.layouts.main')

@section('content')
<div class="header bg-primary pb-6">
    <div class="container-fluid">
        <div class="header-body">
            <div class="row align-items-center py-4">
                <div class="col-lg-6 col-7">
                    <h6 class="h2 text-white d-inline-block mb-0">Dashboard</h6>
                    <nav aria-label="breadcrumb" class="d-none d-md-inline-block ml-md-4">
                        <ol class="breadcrumb breadcrumb-links breadcrumb-dark">
                            <li class="breadcrumb-item"><a href="{{ route('admin') }}"><i class="fas fa-home"></i></a></li>
                            <li class="breadcrumb-item active" aria-current="page">Riwayat Pemesanan</li>
                        </ol>
                    </nav>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- Page content -->
<div class="container-fluid mt--6">
    <div class="row">
        <div class="col">
            <div class="card">
                <!-- Card header -->
                <div class="card-header border-0">
                    <h3 class="mb-0">Riwayat Pemesanan</h3>
                </div>
                <div class="col-lg-12">
                    @if (session('message'))
                    <div class="alert alert-success">
                        {{ session('message') }}
                    </div>
                    @endif                
                    <div class="table-responsive">
                        <table class="table table-flush dataTable" id="datatable-id" role="grid" aria-describedby="datatable-basic_info">
                            <thead class="thead-dark">
                                <tr role="row">
                                    <th>Kode Pembayaran</th>
                                    <th>Nama Pemesan</th>
                                    <th>Tanggal Pesan</th>
                                    <th>Tanggal Reservasi</th>
                                    <th>Total Pembayaran</th>
                                    <th>Total Sudah Dibayar</th>
                                    <th>Status Pembayaran</th>
                                    <th>Bukti Pembayaran</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($reservations as $reservation)
                                    <tr>
                                        <td>{{ $reservation->kode_invoice }}</td>
                                        <td>{{ $reservation->nama_pemesan }}</td>
                                        <td>{{ $reservation->created_at->format('Y-m-d') }}</td>
                                        <td>{{ $reservation->tanggal_reservasi }}</td>
                                        <td>Rp{{ number_format($reservation->total_pembayaran, 0, ',', '.') }}</td>
                                        <td>Rp{{ number_format($reservation->total_pembayaran - $reservation->total_sudah_dibayar, 0, ',', '.') }}</td>
                                        <td>
                                            @if ($reservation->status == 'Lunas')
                                                Lunas
                                            @else
                                                Belum Bayar DP
                                            @endif
                                        </td>
                                        <td>
                                            @if ($reservation->bukti_pembayaran)
                                                <a href="{{ asset('storage/'.$reservation->bukti_pembayaran) }}" class="btn btn-sm btn-info" target="_blank">Lihat Gambar</a>
                                            @else
                                                Belum Dilampirkan
                                            @endif
                                        </td>
                                        <td>
                                            @if ($reservation->status == 'Belum Bayar DP')
                                                <a href="#" class="btn btn-sm btn-warning">Verifikasi</a>
                                                <a href="#" class="btn btn-sm btn-danger" onclick="return confirm('Apakah anda yakin ingin menghapus?')">Hapus</a>
                                            @else
                                                -
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
