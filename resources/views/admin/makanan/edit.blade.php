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
                            <li class="breadcrumb-item"><a href="{{ route('admin.makanan.index') }}">Makanan & Minuman</a></li>
                            <li class="breadcrumb-item active" aria-current="page">Edit</li>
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
                    <h3 class="mb-0">Edit Makanan & Minuman</h3>
                </div>
                <div class="col-lg-12">
                    <form action="{{ route('admin.makanan.update', $menu->id_menu) }}" method="POST">
                        @csrf
                        @method('PUT')
                        
                        <input type="hidden" name="id" value="{{ $menu->id }}">

                        <div class="form-group">
                            <label for="nama_menu">Nama Menu</label>
                            <input type="text" name="nama_menu" class="form-control" value="{{ $menu->nama_menu }}" required>
                        </div>
                    
                        <div class="form-group">
                            <label for="detail_menu">Detail Menu</label>
                            <textarea name="detail_menu" class="form-control" rows="4" required>{{ $menu->detail_menu }}</textarea>
                        </div>
                    
                        <div class="form-group">
                            <label for="kategori">Kategori</label>
                            <select name="kategori" class="form-control">
                                <option value="Makanan" {{ $menu->kategori == 'Makanan' ? 'selected' : '' }}>Makanan</option>
                                <option value="Minuman" {{ $menu->kategori == 'Minuman' ? 'selected' : '' }}>Minuman</option>
                                <option value="Dessert" {{ $menu->kategori == 'Dessert' ? 'selected' : '' }}>Dessert</option>
                                <option value="Paket" {{ $menu->kategori == 'Paket' ? 'selected' : '' }}>Paket</option>
                            </select>
                        </div>
                    
                        <div class="form-group">
                            <label for="stok">Stok</label>
                            <select name="stok" class="form-control">
                                <option value="Tersedia" {{ $menu->stok == 'Tersedia' ? 'selected' : '' }}>Tersedia</option>
                                <option value="Habis" {{ $menu->stok == 'Habis' ? 'selected' : '' }}>Tidak Tersedia</option>
                            </select>
                        </div>
                    
                        <div class="form-group">
                            <label for="harga">Harga</label>
                            <input type="number" name="harga" class="form-control" value="{{ $menu->harga }}" min="0" required>
                        </div>
                    
                        <div class="text-center mb-3">
                            <a href="{{ route('admin.makanan.index') }}" class="btn btn-secondary btn-sm"><i class="fa fa-arrow-left"></i> Back</a>
                            <button type="submit" class="btn btn-success btn-sm">Edit Menu</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
