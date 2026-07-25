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
                            value="{{ request('cari') }}" placeholder="Cari nama menu / kode / no pesanan...">
                        <div class="input-group-append">
                            <button class="btn btn-sm btn-outline-primary" type="submit">
                                <i class="fas fa-search"></i>
                            </button>
                        </div>
                    </div>
                </div>
                <div class="col-md-3 mb-2">
                    <select name="kategori" class="form-control form-control-sm" onchange="this.form.submit()">
                        <option value="">-- Semua Kategori --</option>
                        <option value="Makanan" {{ request('kategori') == 'Makanan' ? 'selected' : '' }}>🍔 Makanan</option>
                        <option value="Minuman" {{ request('kategori') == 'Minuman' ? 'selected' : '' }}>🥤 Minuman</option>
                    </select>
                </div>
                <div class="col-md-2 mb-2">
                    @if(request()->hasAny(['cari', 'kategori']))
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
                        <th>No Pesanan</th>
                        <th>Kode Menu</th>
                        <th>Nama Menu</th>
                        <th>Kategori</th>
                        <th class="text-right">Harga Satuan</th>
                        <th class="text-center">Qty</th>
                        <th class="text-right">Subtotal</th>
                        <th width="130">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($transaksis as $transaksi)
                    <tr>
                        <td class="text-center">{{ $transaksis->firstItem() + $loop->index }}</td>
                        <td>
                            @if($transaksi->pesanan)
                                <a href="{{ route('pesanan.edit', $transaksi->pesanan->id) }}" class="text-primary">
                                    <code>{{ $transaksi->pesanan->no_pesanan }}</code>
                                </a>
                            @else
                                <span class="text-danger small"><i class="fas fa-exclamation-circle"></i> Pesanan Dihapus</span>
                            @endif
                        </td>
                        <td><code>{{ $transaksi->kode_menu }}</code></td>
                        <td><strong>{{ $transaksi->nama_menu }}</strong></td>
                        <td>
                            @if($transaksi->kategori_menu === 'Makanan')
                                <span class="badge badge-warning">🍔 Makanan</span>
                            @elseif($transaksi->kategori_menu === 'Minuman')
                                <span class="badge badge-info">🥤 Minuman</span>
                            @else
                                <span class="badge badge-secondary">{{ $transaksi->kategori_menu ?? '-' }}</span>
                            @endif
                        </td>
                        <td class="text-right">Rp {{ number_format($transaksi->harga_satuan, 0, ',', '.') }}</td>
                        <td class="text-center">
                            <span class="badge badge-primary">{{ $transaksi->jumlah }}x</span>
                        </td>
                        <td class="text-right font-weight-bold text-success">
                            Rp {{ number_format($transaksi->subtotal, 0, ',', '.') }}
                        </td>
                        <td class="text-center">
                            <a href="{{ route('transaksi.show', $transaksi->id) }}" class="btn btn-sm btn-info" title="Lihat Detail">
                                <i class="fas fa-eye"></i>
                            </a>
                            <a href="{{ route('transaksi.edit', $transaksi->id) }}" class="btn btn-sm btn-warning">
                                <i class="fas fa-edit"></i>
                            </a>
                            <form action="{{ route('transaksi.destroy', $transaksi->id) }}" method="POST" class="d-inline"
                                onsubmit="return confirm('Yakin hapus item {{ addslashes($transaksi->nama_menu) }}?');">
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
