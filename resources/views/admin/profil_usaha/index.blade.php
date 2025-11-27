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
                                <li class="breadcrumb-item"><a href="{{ route('admin') }}"><i class="fas fa-home"></i></a>
                                </li>
                                <li class="breadcrumb-item active" aria-current="page">Profil Usaha</li>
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
                    <div class="card-header border-0">
                        <h3 class="mb-0">Profil Usaha Anda</h3>
                    </div>
                    <div class="card-body">
                        <h4>{{ optional($profil)->nama_usaha ?? 'Profil usaha belum tersedia' }}</h4>
                        <p><strong>Deskripsi:</strong> {{ optional($profil)->deskripsi ?? 'Data belum tersedia' }}</p>
                        <p><strong>Alamat:</strong> {{ optional($profil)->alamat ?? 'Data belum tersedia' }}</p>
                        <p><strong>Nomor Telepon:</strong> {{ optional($profil)->nomor_telepon ?? 'Data belum tersedia' }} </p>
                        <p><strong>Tiktok:</strong> {{ optional($profil)->tiktok ?? 'Data belum tersedia' }}</p>
                        <p><strong>Jam Buka:</strong> {{ optional($profil)->jambuka ?? 'Data belum tersedia' }}</p>
                        {{-- <p><strong>Email:</strong> {{ optional($profil)->email ?? 'Data belum tersedia' }}</p> --}}
                        <p><strong>Instagram:</strong> {{ optional($profil)->instagram ?? 'Data belum tersedia' }}</p>
                        <p><strong>Facebook:</strong> {{ optional($profil)->facebook ?? 'Data belum tersedia' }}</p>
                        <p><strong>Maps:</strong></p>

                        @if (optional($profil)->maps_link)
                            <iframe src="{{ $profil->maps_link }}" width="100%" height="450" style="border:0;"
                                allowfullscreen loading="lazy"></iframe>
                        @else
                            <p>Link Maps belum tersedia</p>
                        @endif

                        <p><strong>Gambar Slide Show Restoran pada Homepage:</strong></p>
                        <div class="text-center">
                            @if (optional($profil)->foto_usaha_1)
                                <img class="m-3"
                                    src="{{ asset('storage/' . $profil->foto_usaha_1 ?? 'images/default.jpg') }}"
                                    width="50%">
                            @else
                                <p>Gambar 1 belum tersedia</p>
                            @endif

                            @if (optional($profil)->foto_usaha_2)
                                <img class="m-3"
                                    src="{{ asset('storage/' . $profil->foto_usaha_2 ?? 'images/default.jpg') }}"
                                    width="50%">
                            @else
                                <p>Gambar 2 belum tersedia</p>
                            @endif

                            @if (optional($profil)->foto_usaha_3)
                                <img class="m-3"
                                    src="{{ asset('storage/' . $profil->foto_usaha_3 ?? 'images/default.jpg') }}"
                                    width="50%">
                            @else
                                <p>Gambar 3 belum tersedia</p>
                            @endif
                        </div>

                        <a href="{{ route('admin.profil.edit') }}" class="btn btn-warning mt-3">Edit Profil</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
