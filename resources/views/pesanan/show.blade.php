@extends('layouts.app')

@section('title', 'Detail Pesanan')
@section('page-title', 'Detail Pesanan')

@section('page-action')
    <div>
        <a href="{{ route('pesanan.edit', $pesanan->id) }}" class="btn btn-sm btn-warning">
            <i class="fas fa-edit mr-1"></i> Edit
        </a>
        <a href="{{ route('pesanan.index') }}" class="btn btn-sm btn-secondary">
            <i class="fas fa-arrow-left mr-1"></i> Kembali
        </a>
    </div>
@endsection

@section('content')

<div class="row">
    {{-- Info Pesanan --}}
    <div class="col-lg-5 mb-4">
        <div class="card shadow h-100">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">
                    <i class="fas fa-clipboard-list mr-2"></i>Informasi Pesanan
                </h6>
            </div>
            <div class="card-body">
                <table class="table table-borderless mb-0">
                    <tr>
                        <th class="text-muted" width="130">No Pesanan</th>
                        <td><code class="font-weight-bold">{{ $pesanan->no_pesanan }}</code></td>
                    </tr>
                    <tr>
                        <th class="text-muted">Pelanggan</th>
                        <td>
                            @if($pesanan->pelanggan)
                                <a href="{{ route('pelanggan.show', $pesanan->pelanggan->id) }}">
                                    <strong>{{ $pesanan->pelanggan->nama_pelanggan }}</strong>
                                </a>
                                @if($pesanan->pelanggan->tipe_pelanggan === 'VIP')
                                    <span class="badge badge-warning ml-1"><i class="fas fa-crown"></i></span>
                                @elseif($pesanan->pelanggan->tipe_pelanggan === 'Member')
                                    <span class="badge badge-info ml-1"><i class="fas fa-star"></i></span>
                                @endif
                            @else
                                <span class="text-muted">-</span>
                            @endif
                        </td>
                    </tr>
                    <tr>
                        <th class="text-muted">No Meja</th>
                        <td><span class="badge badge-light border font-weight-bold">Meja {{ $pesanan->no_meja }}</span></td>
                    </tr>
                    <tr>
                        <th class="text-muted">Tipe Pesanan</th>
                        <td>
                            @if($pesanan->tipe_pesanan === 'Dine In')
                                <span class="badge badge-primary">🍽 Dine In</span>
                            @elseif($pesanan->tipe_pesanan === 'Take Away')
                                <span class="badge badge-info">🥡 Take Away</span>
                            @else
                                <span class="badge badge-warning">🚗 Delivery</span>
                            @endif
                        </td>
                    </tr>
                    <tr>
                        <th class="text-muted">Status</th>
                        <td>
                            <span class="badge badge-{{
                                $pesanan->status === 'Selesai'   ? 'success' :
                                ($pesanan->status === 'Diproses' ? 'warning' :
                                ($pesanan->status === 'Pending'  ? 'secondary' : 'danger'))
                            }} badge-pill">{{ $pesanan->status }}</span>
                        </td>
                    </tr>
                    <tr>
                        <th class="text-muted">Metode Bayar</th>
                        <td>{{ $pesanan->metode_bayar ?? '-' }}</td>
                    </tr>
                    <tr>
                        <th class="text-muted">Catatan</th>
                        <td>{{ $pesanan->catatan ?? '-' }}</td>
                    </tr>
                    <tr>
                        <th class="text-muted">Dibuat</th>
                        <td>{{ $pesanan->created_at->format('d M Y, H:i') }}</td>
                    </tr>
                </table>
            </div>
        </div>
    </div>

    {{-- Ringkasan Harga --}}
    <div class="col-lg-7 mb-4">
        <div class="card shadow h-100">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">
                    <i class="fas fa-money-bill-wave mr-2"></i>Ringkasan Harga
                </h6>
            </div>
            <div class="card-body d-flex flex-column justify-content-center align-items-center">
                @php
                    $jumlahItem = $pesanan->transaksis->count();
                    $totalQty   = $pesanan->transaksis->sum('jumlah');
                @endphp
                <div class="row w-100 text-center mb-4">
                    <div class="col-6">
                        <div class="border rounded py-3">
                            <div class="h3 font-weight-bold text-primary mb-0">{{ $jumlahItem }}</div>
                            <small class="text-muted">Jenis Menu</small>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="border rounded py-3">
                            <div class="h3 font-weight-bold text-info mb-0">{{ $totalQty }}</div>
                            <small class="text-muted">Total Item (Qty)</small>
                        </div>
                    </div>
                </div>
                <hr class="w-100">
                <p class="text-muted mb-1">Total Harga Pesanan</p>
                <h2 class="font-weight-bold text-success">Rp {{ number_format($pesanan->total_harga, 0, ',', '.') }}</h2>
            </div>
        </div>
    </div>
</div>

{{-- Tabel Item Transaksi --}}
<div class="card shadow mb-4">
    <div class="card-header py-3 d-flex justify-content-between align-items-center">
        <h6 class="m-0 font-weight-bold text-primary">
            <i class="fas fa-receipt mr-2"></i>Item Pesanan (Transaksi)
        </h6>
        <a href="{{ route('transaksi.create') }}" class="btn btn-sm btn-primary">
            <i class="fas fa-plus mr-1"></i> Tambah Item
        </a>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered table-hover">
                <thead class="thead-light">
                    <tr>
                        <th width="50">No</th>
                        <th>Kode Menu</th>
                        <th>Nama Menu</th>
                        <th>Kategori</th>
                        <th class="text-right">Harga Satuan</th>
                        <th class="text-center">Qty</th>
                        <th class="text-right">Subtotal</th>
                        <th width="100">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($pesanan->transaksis as $i => $transaksi)
                    <tr>
                        <td class="text-center">{{ $i + 1 }}</td>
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
                        <td class="text-center"><span class="badge badge-primary">{{ $transaksi->jumlah }}x</span></td>
                        <td class="text-right font-weight-bold text-success">Rp {{ number_format($transaksi->subtotal, 0, ',', '.') }}</td>
                        <td class="text-center">
                            <a href="{{ route('transaksi.show', $transaksi->id) }}" class="btn btn-sm btn-info" title="Detail">
                                <i class="fas fa-eye"></i>
                            </a>
                            <a href="{{ route('transaksi.edit', $transaksi->id) }}" class="btn btn-sm btn-warning" title="Edit">
                                <i class="fas fa-edit"></i>
                            </a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" class="text-center text-muted py-4">
                            <i class="fas fa-receipt fa-2x mb-2 d-block"></i>
                            Belum ada item pada pesanan ini.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
                @if($pesanan->transaksis->count() > 0)
                <tfoot class="thead-light">
                    <tr>
                        <th colspan="6" class="text-right">Total</th>
                        <th class="text-right text-success">Rp {{ number_format($pesanan->total_harga, 0, ',', '.') }}</th>
                        <th></th>
                    </tr>
                </tfoot>
                @endif
            </table>
        </div>
    </div>
</div>

@endsection
