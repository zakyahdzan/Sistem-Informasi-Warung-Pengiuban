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
                                <li class="breadcrumb-item active" aria-current="page">Edit Profil Usaha</li>
                            </ol>
                        </nav>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="container-fluid mt--6">
        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
        @endif
        <div class="row">
            <div class="col">
                <div class="card">
                    <div class="card-header border-0">
                        <h3 class="mb-0">Edit Profil Usaha Anda</h3>
                    </div>
                    <div class="col-lg-12">
                        <div class="card-body">
                            <form action="{{ route('admin.profil.update') }}" method="POST" enctype="multipart/form-data">
                                @csrf
                                @method('PUT')

                                <label>Nama Usaha</label>
                                <input type="text" class="form-control" name="nama_usaha"
                                    value="{{ $profil->nama_usaha }}" required>

                                <label>Deskripsi Singkat Usaha</label>
                                <textarea type="text" rows="5" class="form-control" name="deskripsi" required>{{ $profil->deskripsi }}</textarea>

                                <label>Alamat</label>
                                <input type="text" class="form-control" name="alamat" value="{{ $profil->alamat }}"
                                    required>

                                <label>Nomor Telepon</label>
                                <input type="text" class="form-control" name="nomor_telepon"
                                    value="{{ $profil->nomor_telepon }}" required>

                                {{-- <label>Email</label>
                                <input type="email" class="form-control" name="email" value="{{ $profil->email }}"> --}}

                                <label>Tiktok</label>
                                <input type="text" class="form-control" name="tiktok" value="{{ $profil->tiktok }}">

                                <label>Jam Buka</label>
                                <input type="text" class="form-control" name="jambuka" value="{{ $profil->jambuka }}">


                                <label>Instagram</label>
                                <input type="text" class="form-control" name="instagram"
                                    value="{{ $profil->instagram }}">

                                <label>Facebook</label>
                                <input type="text" class="form-control" name="facebook" value="{{ $profil->facebook }}">

                                <label>Maps Link</label>
                                <textarea type="text" rows="5" class="form-control" name="maps_link">{{ $profil->maps_link }}</textarea>

                                <label class="font-weight-bold">Gambar Slide Show Restoran:</label><br>
                                <div class="row">
                                    <div class="col-sm-4 text-center">
                                        <img class="m-3" src="{{ asset('storage/' . $profil->foto_usaha_1) }}"
                                            width="100%"><br>
                                        Gambar 1
                                    </div>
                                    <div class="col-sm-4 text-center">
                                        <img class="m-3" src="{{ asset('storage/' . $profil->foto_usaha_2) }}"
                                            width="100%"><br>
                                        Gambar 2
                                    </div>
                                    <div class="col-sm-4 text-center">
                                        <img class="m-3" src="{{ asset('storage/' . $profil->foto_usaha_3) }}"
                                            width="100%"><br>
                                        Gambar 3
                                    </div>
                                </div>
                                <small>* Kosongi jika tidak ingin mengganti gambar</small><br>
                                <label>Gambar 1</label>
                                <input type="file" class="form-control-file" name="foto_usaha_1"
                                    accept=".jpg, .jpeg, .png">

                                <label>Gambar 2</label>
                                <input type="file" class="form-control-file" name="foto_usaha_2"
                                    accept=".jpg, .jpeg, .png">

                                <label>Gambar 3</label>
                                <input type="file" class="form-control-file" name="foto_usaha_3"
                                    accept=".jpg, .jpeg, .png">

                                <button type="submit" class="btn btn-primary mt-3">Edit Profil Usaha</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
