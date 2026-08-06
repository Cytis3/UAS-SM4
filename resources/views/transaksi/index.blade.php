@extends('layouts.app')

@section('title', 'Data Transaksi (Item Pesanan)')
@section('page-title', 'Data Transaksi Item')

@section('content')
<div class="card shadow mb-4">
    <div class="card-header py-3 d-flex justify-content-between align-items-center">
        <h6 class="m-0 font-weight-bold text-primary">
            <i class="fas fa-receipt mr-2"></i>Data Transaksi (Item Pesanan)
        </h6>
        <a href="{{ route('transaksi.create') }}" class="btn btn-sm btn-primary">
            <i class="fas fa-plus mr-1"></i> Tambah Item
        </a>
    </div>
    <div class="card-body">

        {{-- Form Pencarian & Filter --}}
        <form method="GET" action="{{ route('transaksi.index') }}" class="mb-3">
            <div class="row">
                <div class="col-md-5 mb-2">
                    <div class="input-group">
                        <input type="text" class="form-control form-control-sm" name="cari"
                            value="{{ request('cari') }}" placeholder="Cari kode struk, pelanggan, menu...">
                        <div class="input-group-append">
                            <button class="btn btn-sm btn-outline-primary" type="submit">
                                <i class="fas fa-search"></i>
                            </button>
                        </div>
                    </div>
                </div>
                <div class="col-md-2 mb-2">
                    @if(request()->has('cari'))
                        <a href="{{ route('transaksi.index') }}" class="btn btn-sm btn-secondary btn-block">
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
                        <th>Tanggal</th>
                        <th>Kode Struk</th>
                        <th>Pelanggan</th>
                        <th>Menu</th>
                        <th class="text-right">Harga</th>
                        <th class="text-center">Jumlah</th>
                        <th class="text-right">Total</th>
                        <th width="130">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($transaksis as $transaksi)
                    <tr>
                        <td class="text-center">{{ $transaksis->firstItem() + $loop->index }}</td>
                        <td>{{ $transaksi->tanggal_transaksi->format('d/m/Y H:i') }}</td>
                        <td><code>{{ $transaksi->kode_struk }}</code></td>
                        <td>
                            @if($transaksi->pelanggan)
                                <a href="{{ route('pelanggan.show', $transaksi->pelanggan->id) }}" class="text-primary">
                                    <strong>{{ $transaksi->pelanggan->nama_pelanggan }}</strong>
                                </a>
                            @else
                                <span class="text-danger small"><i class="fas fa-exclamation-circle"></i> Pelanggan Dihapus</span>
                            @endif
                        </td>
                        <td>
                            @if($transaksi->menu)
                                <strong>{{ $transaksi->menu->nama_menu }}</strong>
                            @else
                                <span class="text-danger small"><i class="fas fa-exclamation-circle"></i> Menu Dihapus</span>
                            @endif
                        </td>
                        <td class="text-right">Rp {{ $transaksi->menu ? number_format($transaksi->menu->harga, 0, ',', '.') : 0 }}</td>
                        <td class="text-center">
                            <span class="badge badge-primary">{{ $transaksi->jumlah }}x</span>
                        </td>
                        <td class="text-right font-weight-bold text-success">
                            Rp {{ number_format($transaksi->total_harga, 0, ',', '.') }}
                        </td>
                        <td class="text-center">
                            <a href="{{ route('transaksi.show', $transaksi->id) }}" class="btn btn-sm btn-info" title="Lihat Detail">
                                <i class="fas fa-eye"></i>
                            </a>
                            <a href="{{ route('transaksi.edit', $transaksi->id) }}" class="btn btn-sm btn-warning">
                                <i class="fas fa-edit"></i>
                            </a>
                            <form action="{{ route('transaksi.destroy', $transaksi->id) }}" method="POST" class="d-inline"
                                onsubmit="return confirm('Yakin hapus transaksi {{ $transaksi->kode_struk }}?');">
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
                            Tidak ada data transaksi yang ditemukan.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Info & Pagination --}}
        <div class="d-flex justify-content-between align-items-center mt-3">
            <small class="text-muted">
                Menampilkan {{ $transaksis->firstItem() ?? 0 }} - {{ $transaksis->lastItem() ?? 0 }}
                dari {{ $transaksis->total() }} data
            </small>
            {{ $transaksis->links() }}
        </div>

    </div>
</div>
@endsection
