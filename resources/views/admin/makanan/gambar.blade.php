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
                            <li class="breadcrumb-item active" aria-current="page">Gambar Menu</li>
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
                    <h3 class="mb-0">Gambar Menu</h3>
                </div>
                <div class="col-lg-12">
                    <button class="btn btn-primary mb-3" data-toggle="modal" data-target="#tambahgambarmodal">
                        <i class="fa fa-plus"></i> Tambah Gambar
                    </button>

                    <table class="table table-flush dataTable">
                        <thead class="thead-dark">
                            <tr>
                                <th>Gambar</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($gambar as $g)
                            <tr>
                                <td>
                                    <center>
                                        <img width="350px" src="{{ asset('storage/' . $g->gambar) }}" alt="Gambar Menu">
                                    </center>
                                </td>
                                <td>
                                    <form action="{{ route('admin.makanan.gambar.destroy', $g->id_gambar) }}" method="POST" onsubmit="return confirm('Yakin hapus gambar?')">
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

<!-- Modal -->
<div class="modal fade" id="tambahgambarmodal" tabindex="-1" role="dialog">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Tambah Gambar Menu</h5>
                <button type="button" class="close" data-dismiss="modal">
                    <span>&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form action="{{ route('admin.makanan.gambar.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <input type="hidden" name="id_menu" value="{{ $menu->id_menu }}">
                    <div class="form-group">
                        <label>Gambar</label>
                        <input type="file" name="gambar" required>
                    </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                <button type="submit" class="btn btn-primary">Save changes</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
