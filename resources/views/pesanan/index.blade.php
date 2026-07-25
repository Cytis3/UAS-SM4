@extends('layouts.app')

@section('title', 'Data Pesanan')
@section('page-title', 'Data Pesanan')

@section('content')
<div class="card shadow mb-4">
    <div class="card-header py-3 d-flex justify-content-between align-items-center">
        <h6 class="m-0 font-weight-bold text-primary">
            <i class="fas fa-clipboard-list mr-2"></i>Data Pesanan
        </h6>
        <a href="{{ route('pesanan.create') }}" class="btn btn-sm btn-primary">
            <i class="fas fa-plus mr-1"></i> Tambah Pesanan
        </a>
    </div>
    <div class="card-body">

        {{-- Form Pencarian & Filter --}}
        <form method="GET" action="{{ route('pesanan.index') }}" class="mb-3">
            <div class="row">
                <div class="col-md-4 mb-2">
                    <div class="input-group">
                        <input type="text" class="form-control form-control-sm" name="cari"
                            value="{{ request('cari') }}" placeholder="Cari no pesanan / meja / pelanggan...">
                        <div class="input-group-append">
                            <button class="btn btn-sm btn-outline-primary" type="submit">
                                <i class="fas fa-search"></i>
                            </button>
                        </div>
                    </div>
                </div>
                <div class="col-md-2 mb-2">
                    <select name="tipe" class="form-control form-control-sm" onchange="this.form.submit()">
                        <option value="">-- Semua Tipe --</option>
                        <option value="Dine In" {{ request('tipe') == 'Dine In' ? 'selected' : '' }}>Dine In</option>
                        <option value="Take Away" {{ request('tipe') == 'Take Away' ? 'selected' : '' }}>Take Away</option>
                        <option value="Delivery" {{ request('tipe') == 'Delivery' ? 'selected' : '' }}>Delivery</option>
                    </select>
                </div>
                <div class="col-md-2 mb-2">
                    <select name="status" class="form-control form-control-sm" onchange="this.form.submit()">
                        <option value="">-- Semua Status --</option>
                        <option value="Pending" {{ request('status') == 'Pending' ? 'selected' : '' }}>Pending</option>
                        <option value="Diproses" {{ request('status') == 'Diproses' ? 'selected' : '' }}>Diproses</option>
                        <option value="Selesai" {{ request('status') == 'Selesai' ? 'selected' : '' }}>Selesai</option>
                        <option value="Dibatalkan" {{ request('status') == 'Dibatalkan' ? 'selected' : '' }}>Dibatalkan</option>
                    </select>
                </div>
                <div class="col-md-2 mb-2">
                    @if(request()->hasAny(['cari', 'tipe', 'status']))
                        <a href="{{ route('pesanan.index') }}" class="btn btn-sm btn-secondary btn-block">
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
                        <th>No Pesanan</th>
                        <th>Pelanggan</th>
                        <th>No Meja</th>
                        <th>Tipe</th>
                        <th>Total Harga</th>
                        <th>Metode</th>
                        <th>Status</th>
                        <th width="130">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($pesanans as $pesanan)
                    <tr>
                        <td class="text-center">{{ $pesanans->firstItem() + $loop->index }}</td>
                        <td><code>{{ $pesanan->no_pesanan }}</code></td>
                        <td>
                            @if($pesanan->pelanggan)
                                <strong>{{ $pesanan->pelanggan->nama_pelanggan }}</strong>
                                @if($pesanan->pelanggan->tipe_pelanggan === 'VIP')
                                    <span class="badge badge-warning ml-1" title="VIP"><i class="fas fa-crown"></i></span>
                                @elseif($pesanan->pelanggan->tipe_pelanggan === 'Member')
                                    <span class="badge badge-info ml-1" title="Member"><i class="fas fa-star"></i></span>
                                @endif
                            @else
                                <span class="text-muted">-</span>
                            @endif
                        </td>
                        <td class="text-center">
                            <span class="badge badge-light border">Meja {{ $pesanan->no_meja }}</span>
                        </td>
                        <td>
                            @if($pesanan->tipe_pesanan === 'Dine In')
                                <span class="badge badge-primary">🍽 Dine In</span>
                            @elseif($pesanan->tipe_pesanan === 'Take Away')
                                <span class="badge badge-info">🥡 Take Away</span>
                            @else
                                <span class="badge badge-warning">🚗 Delivery</span>
                            @endif
                        </td>
                        <td class="text-right font-weight-bold">
                            Rp {{ number_format($pesanan->total_harga, 0, ',', '.') }}
                        </td>
                        <td>{{ $pesanan->metode_bayar ?? '-' }}</td>
                        <td class="text-center">
                            <span class="badge badge-{{
                                $pesanan->status === 'Selesai'    ? 'success' :
                                ($pesanan->status === 'Diproses'  ? 'warning' :
                                ($pesanan->status === 'Pending'   ? 'secondary' : 'danger'))
                            }}">
                                {{ $pesanan->status }}
                            </span>
                        </td>
                        <td class="text-center">
                            <a href="{{ route('pesanan.show', $pesanan->id) }}" class="btn btn-sm btn-info" title="Lihat Detail">
                                <i class="fas fa-eye"></i>
                            </a>
                            <a href="{{ route('pesanan.edit', $pesanan->id) }}" class="btn btn-sm btn-warning">
                                <i class="fas fa-edit"></i>
                            </a>
                            <form action="{{ route('pesanan.destroy', $pesanan->id) }}" method="POST" class="d-inline"
                                onsubmit="return confirm('Yakin hapus pesanan {{ addslashes($pesanan->no_pesanan) }}?');">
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
                        <td colspan="9" class="text-center text-muted py-4">
                            <i class="fas fa-search fa-2x mb-2 d-block"></i>
                            Tidak ada data pesanan yang ditemukan.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Info & Pagination --}}
        <div class="d-flex justify-content-between align-items-center mt-3">
            <small class="text-muted">
                Menampilkan {{ $pesanans->firstItem() ?? 0 }} - {{ $pesanans->lastItem() ?? 0 }}
                dari {{ $pesanans->total() }} data
            </small>
            {{ $pesanans->links() }}
        </div>

    </div>
</div>
@endsection
