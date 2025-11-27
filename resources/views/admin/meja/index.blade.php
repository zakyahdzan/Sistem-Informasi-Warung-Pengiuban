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
                                <li class="breadcrumb-item active" aria-current="page">Manajemen Meja</li>
                            </ol>
                        </nav>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="container-fluid mt--6">
        <div class="row">
            <div class="col">
                <div class="card">
                    <div class="card-header border-0">
                        <h3 class="mb-0">Manajemen Meja</h3>
                    </div>
                    <div class="col-lg-12">
                        @if (session('success'))
                            <div class="alert alert-success">{{ session('success') }}</div>
                        @endif
                        @if (session('error'))
                            <div class="alert alert-danger">{{ session('error') }}</div>
                        @endif
                        <button class="btn btn-primary mb-3" data-toggle="modal" data-target="#tambahmejamodal"><i
                                class="fa fa-plus"></i> Tambah Meja</button>
                        <div class="table-responsive">
                            <table class="table table-flush dataTable" id="datatable-id">
                                <thead class="thead-dark">
                                    <tr>
                                        <th>Nomor Meja</th>
                                        <th>Kapasitas (Orang)</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($mejas as $meja)
                                        <tr>
                                            <td>{{ $meja->nomor_meja }}</td>
                                            <td>{{ $meja->kapasitas_meja }} Orang</td>
                                            <td>
                                                <a href="{{ route('gambar.index', $meja->id) }}"
                                                    class="btn btn-sm btn-info">Gambar</a>
                                                <!-- Tombol Edit buka modal unik per meja -->
                                                <button data-toggle="modal" data-target="#editmejamodal{{ $meja->id }}"
                                                    class="btn btn-sm btn-warning">Edit</button>
                                                <form action="{{ route('meja.destroy', $meja->id) }}" method="POST"
                                                    class="d-inline"
                                                    onsubmit="return confirm('Apakah Anda yakin ingin menghapus meja {{ $meja->nomor_meja }}?');">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-sm btn-danger">Hapus</button>
                                                </form>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                            {{-- <div class="d-flex justify-content-end mt-3">
                                {{ $mejas->links('vendor.pagination.bootstrap-4') }}
                            </div> --}}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Tambah -->
    <div class="modal fade" id="tambahmejamodal" tabindex="-1" role="dialog" aria-labelledby="tambahMejaLabel"
        aria-hidden="true">
        <div class="modal-dialog" role="document">
            <form action="{{ route('meja.store') }}" method="POST" class="modal-content">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title" id="tambahMejaLabel">Tambah Meja</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="form-group">
                        <label>Nomor Meja</label>
                        <input type="text" class="form-control" name="nomor_meja" required>
                    </div>
                    <div class="form-group">
                        <label>Kapasitas (Orang)</label>
                        <input type="number" min="1" class="form-control" name="kapasitas_meja" required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary">Save changes</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Modal Edit untuk masing-masing meja -->
    @foreach ($mejas as $meja)
        <div class="modal fade" id="editmejamodal{{ $meja->id }}" tabindex="-1" role="dialog"
            aria-labelledby="editMejaLabel{{ $meja->id }}" aria-hidden="true">
            <div class="modal-dialog" role="document">
                <form action="{{ route('meja.update', $meja->id) }}" method="POST" class="modal-content">
                    @csrf
                    @method('PUT')
                    <div class="modal-header">
                        <h5 class="modal-title" id="editMejaLabel{{ $meja->id }}">Edit Meja {{ $meja->nomor_meja }}
                        </h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <div class="form-group">
                            <label>Nomor Meja</label>
                            <input type="text" class="form-control" name="nomor_meja" value="{{ $meja->nomor_meja }}"
                                required>
                        </div>
                        <div class="form-group">
                            <label>Kapasitas (Orang)</label>
                            <input type="number" min="1" class="form-control" name="kapasitas_meja"
                                value="{{ $meja->kapasitas_meja }}" required>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                        <button type="submit" class="btn btn-success">Simpan Perubahan</button>
                    </div>
                </form>
            </div>
        </div>
    @endforeach
@endsection
