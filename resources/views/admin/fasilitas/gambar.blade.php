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
                            <li class="breadcrumb-item"><a href="{{ route('fasilitas.index') }}">Fasilitas</a></li>
                            <li class="breadcrumb-item active" aria-current="page">Gambar Fasilitas</li>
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
                    <h3 class="mb-0">Gambar Fasilitas</h3>
                </div>
                <div class="col-lg-12">

                    <!-- ✅ Tampilkan pesan jika ada -->
                    @if (session('message'))
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            {{ session('message') }}
                            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                    @endif

                    <!-- Form untuk menambah gambar -->
                    <form action="{{ route('admin.fasilitas.storeImage', $fasilitas->id) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <div class="form-group">
                            <label>Tambah Gambar Fasilitas</label>
                            <input type="file" name="gambar" class="form-control" required>
                        </div>
                        <button type="submit" class="btn btn-primary mb-3">Tambah Gambar</button>
                    </form>

                    <!-- Menampilkan Gambar yang Sudah Ada -->
                    <table class="table table-flush">
                        <thead class="thead-dark">
                            <tr>
                                <th>Gambar</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($fasilitas->gambar as $gambar)
                            <tr>
                                <td>
                                    <center>
                                        <img width="350px" src="{{ asset('storage/' . $gambar->gambar) }}" alt="Gambar Fasilitas">
                                    </center>
                                </td>
                                <td>
                                    <!-- Form untuk menghapus gambar -->
                                    <form action="{{ route('admin.fasilitas.destroyImage', $gambar->id) }}" method="POST" onsubmit="return confirm('Yakin hapus gambar?')">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn btn-sm btn-danger">Hapus</button>
                                    </form>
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
@endsection
