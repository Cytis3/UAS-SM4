@extends('layouts.app')

@section('title', 'Data Menu')
@section('page-title', 'Data Menu')

@section('content')
<div class="card shadow mb-4">
    <div class="card-header py-3 d-flex justify-content-between align-items-center">
        <h6 class="m-0 font-weight-bold text-primary">
            <i class="fas fa-hamburger mr-2"></i>Data Menu
        </h6>
        <a href="{{ route('menu.create') }}" class="btn btn-sm btn-primary">
            <i class="fas fa-plus mr-1"></i> Tambah Menu
        </a>
    </div>
    <div class="card-body">

        {{-- Form Pencarian & Filter --}}
        <form method="GET" action="{{ route('menu.index') }}" class="mb-3">
            <div class="row">
                <div class="col-md-5 mb-2">
                    <div class="input-group">
                        <input type="text" class="form-control form-control-sm" name="cari"
                            value="{{ request('cari') }}" placeholder="Cari nama menu...">
                        <div class="input-group-append">
                            <button class="btn btn-sm btn-outline-primary" type="submit">
                                <i class="fas fa-search"></i>
                            </button>
                        </div>
                    </div>
                </div>
                <div class="col-md-2 mb-2">
                    @if(request()->has('cari'))
                        <a href="{{ route('menu.index') }}" class="btn btn-sm btn-secondary btn-block">
                            <i class="fas fa-times"></i> Reset
                        </a>
                    @endif
                </div>
            </div>
        </form>

        {{-- Tabel Data --}}
        <div class="table-responsive">
            <table class="table table-bordered table-hover" width="100%" cellspacing="0">
                <thead class="thead-light">
                    <tr>
                        <th width="50">No</th>
                        <th width="100">Gambar</th>
                        <th>Nama Menu</th>
                        <th>Harga</th>
                        <th width="160">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($menus as $menu)
                    <tr>
                        <td class="text-center">{{ $menus->firstItem() + $loop->index }}</td>
                        <td class="text-center">
                            @if($menu->gambar)
                                <img src="{{ asset('storage/' . $menu->gambar) }}" alt="{{ $menu->nama_menu }}" width="50" class="img-thumbnail">
                            @else
                                <span class="text-muted"><i class="fas fa-image"></i></span>
                            @endif
                        </td>
                        <td>
                            <strong>{{ $menu->nama_menu }}</strong>
                        </td>
                        <td>{{ $menu->harga_format }}</td>
                        <td class="text-center">
                            <a href="{{ route('menu.show', $menu->id) }}" class="btn btn-sm btn-info" title="Lihat Detail">
                                <i class="fas fa-eye"></i>
                            </a>
                            <a href="{{ route('menu.edit', $menu->id) }}" class="btn btn-sm btn-warning">
                                <i class="fas fa-edit"></i> Edit
                            </a>
                            <form action="{{ route('menu.destroy', $menu->id) }}" method="POST" class="d-inline"
                                onsubmit="return confirm('Yakin hapus menu {{ addslashes($menu->nama_menu) }}?');">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-sm btn-danger" type="submit">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="text-center text-muted py-4">
                            <i class="fas fa-search fa-2x mb-2 d-block"></i>
                            Tidak ada data menu yang ditemukan.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Info & Pagination --}}
        <div class="d-flex justify-content-between align-items-center mt-3">
            <small class="text-muted">
                Menampilkan {{ $menus->firstItem() ?? 0 }} - {{ $menus->lastItem() ?? 0 }}
                dari {{ $menus->total() }} data
            </small>
            {{ $menus->links() }}
        </div>

    </div>
</div>
@endsection
