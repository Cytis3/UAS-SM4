@extends('layouts.app')

@section('title', 'Data Pelanggan')
@section('page-title', 'Data Pelanggan')

@section('content')
<div class="card shadow mb-4">
    <div class="card-header py-3 d-flex justify-content-between align-items-center">
        <h6 class="m-0 font-weight-bold text-primary">
            <i class="fas fa-users mr-2"></i>Data Pelanggan
        </h6>
        <a href="{{ route('pelanggan.create') }}" class="btn btn-sm btn-primary">
            <i class="fas fa-plus mr-1"></i> Tambah Pelanggan
        </a>
    </div>
    <div class="card-body">

        {{-- Form Pencarian & Filter --}}
        <form method="GET" action="{{ route('pelanggan.index') }}" class="mb-3">
            <div class="row">
                <div class="col-md-5 mb-2">
                    <div class="input-group">
                        <input type="text" class="form-control form-control-sm" name="cari"
                            value="{{ request('cari') }}" placeholder="Cari nama / kode / telpon...">
                        <div class="input-group-append">
                            <button class="btn btn-sm btn-outline-primary" type="submit">
                                <i class="fas fa-search"></i>
                            </button>
                        </div>
                    </div>
                </div>
                <div class="col-md-3 mb-2">
                    <select name="tipe" class="form-control form-control-sm" onchange="this.form.submit()">
                        <option value="">-- Semua Tipe --</option>
                        <option value="Umum" {{ request('tipe') == 'Umum' ? 'selected' : '' }}>Umum</option>
                        <option value="Member" {{ request('tipe') == 'Member' ? 'selected' : '' }}>Member</option>
                        <option value="VIP" {{ request('tipe') == 'VIP' ? 'selected' : '' }}>VIP</option>
                    </select>
                </div>
                <div class="col-md-2 mb-2">
                    <select name="status" class="form-control form-control-sm" onchange="this.form.submit()">
                        <option value="">-- Semua Status --</option>
                        <option value="Aktif" {{ request('status') == 'Aktif' ? 'selected' : '' }}>Aktif</option>
                        <option value="Nonaktif" {{ request('status') == 'Nonaktif' ? 'selected' : '' }}>Nonaktif</option>
                    </select>
                </div>
                <div class="col-md-2 mb-2">
                    @if(request()->hasAny(['cari', 'tipe', 'status']))
                        <a href="{{ route('pelanggan.index') }}" class="btn btn-sm btn-secondary btn-block">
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
                        <th>Kode</th>
                        <th>Nama Pelanggan</th>
                        <th>No Telpon</th>
                        <th>Tipe</th>
                        <th>Status</th>
                        <th width="160">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($pelanggans as $pelanggan)
                    <tr>
                        <td class="text-center">{{ $pelanggans->firstItem() + $loop->index }}</td>
                        <td><code>{{ $pelanggan->kode_pelanggan }}</code></td>
                        <td>
                            <strong>{{ $pelanggan->nama_pelanggan }}</strong>
                        </td>
                        <td>{{ $pelanggan->no_telpon ?? '-' }}</td>
                        <td>
                            @if($pelanggan->tipe_pelanggan === 'VIP')
                                <span class="badge badge-warning"><i class="fas fa-crown mr-1"></i>VIP</span>
                            @elseif($pelanggan->tipe_pelanggan === 'Member')
                                <span class="badge badge-info"><i class="fas fa-star mr-1"></i>Member</span>
                            @else
                                <span class="badge badge-secondary">Umum</span>
                            @endif
                        </td>
                        <td class="text-center">
                            <span class="badge badge-{{ $pelanggan->status === 'Aktif' ? 'success' : 'danger' }} badge-pill">
                                <i class="fas fa-circle" style="font-size:8px;"></i>
                                {{ $pelanggan->status }}
                            </span>
                        </td>
                        <td class="text-center">
                            <a href="{{ route('pelanggan.show', $pelanggan->id) }}" class="btn btn-sm btn-info" title="Lihat Detail">
                                <i class="fas fa-eye"></i>
                            </a>
                            <a href="{{ route('pelanggan.edit', $pelanggan->id) }}" class="btn btn-sm btn-warning">
                                <i class="fas fa-edit"></i> Edit
                            </a>
                            <form action="{{ route('pelanggan.destroy', $pelanggan->id) }}" method="POST" class="d-inline"
                                onsubmit="return confirm('Yakin hapus pelanggan {{ addslashes($pelanggan->nama_pelanggan) }}?');">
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
                        <td colspan="7" class="text-center text-muted py-4">
                            <i class="fas fa-search fa-2x mb-2 d-block"></i>
                            Tidak ada data pelanggan yang ditemukan.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Info & Pagination --}}
        <div class="d-flex justify-content-between align-items-center mt-3">
            <small class="text-muted">
                Menampilkan {{ $pelanggans->firstItem() ?? 0 }} - {{ $pelanggans->lastItem() ?? 0 }}
                dari {{ $pelanggans->total() }} data
            </small>
            {{ $pelanggans->links() }}
        </div>

    </div>
</div>
@endsection
