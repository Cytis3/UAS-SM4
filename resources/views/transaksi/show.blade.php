@extends('layouts.app')

@section('title', 'Detail Transaksi Item')
@section('page-title', 'Detail Item Transaksi')

@section('page-action')
    <div>
        <a href="{{ route('transaksi.edit', $transaksi->id) }}" class="btn btn-sm btn-warning">
            <i class="fas fa-edit mr-1"></i> Edit
        </a>
        <a href="{{ route('transaksi.index') }}" class="btn btn-sm btn-secondary">
            <i class="fas fa-arrow-left mr-1"></i> Kembali
        </a>
    </div>
@endsection

@section('content')

<div class="row justify-content-center">
    <div class="col-lg-7 mb-4">

        {{-- Info Item Menu --}}
        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">
                    <i class="fas fa-utensils mr-2"></i>Detail Item Menu
                </h6>
            </div>
            <div class="card-body">
                <table class="table table-borderless mb-0">
                    <tr>
                        <th class="text-muted" width="140">Kode Menu</th>
                        <td><code class="font-weight-bold">{{ $transaksi->kode_menu }}</code></td>
                    </tr>
                    <tr>
                        <th class="text-muted">Nama Menu</th>
                        <td><strong>{{ $transaksi->nama_menu }}</strong></td>
                    </tr>
                    <tr>
                        <th class="text-muted">Kategori</th>
                        <td>
                            @if($transaksi->kategori_menu === 'Makanan')
                                <span class="badge badge-warning">🍔 Makanan</span>
                            @elseif($transaksi->kategori_menu === 'Minuman')
                                <span class="badge badge-info">🥤 Minuman</span>
                            @else
                                <span class="badge badge-secondary">{{ $transaksi->kategori_menu ?? '-' }}</span>
                            @endif
                        </td>
                    </tr>
                    <tr>
                        <th class="text-muted">Harga Satuan</th>
                        <td class="font-weight-bold">Rp {{ number_format($transaksi->harga_satuan, 0, ',', '.') }}</td>
                    </tr>
                    <tr>
                        <th class="text-muted">Jumlah (Qty)</th>
                        <td><span class="badge badge-primary font-weight-bold" style="font-size:14px;">{{ $transaksi->jumlah }}x</span></td>
                    </tr>
                    <tr>
                        <th class="text-muted">Subtotal</th>
                        <td><h5 class="text-success font-weight-bold mb-0">Rp {{ number_format($transaksi->subtotal, 0, ',', '.') }}</h5></td>
                    </tr>
                    <tr>
                        <th class="text-muted">Dibuat</th>
                        <td>{{ $transaksi->created_at->format('d M Y, H:i') }}</td>
                    </tr>
                </table>
            </div>
        </div>

        {{-- Info Pesanan Terkait --}}
        <div class="card shadow">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">
                    <i class="fas fa-clipboard-list mr-2"></i>Pesanan Terkait
                </h6>
            </div>
            <div class="card-body">
                @if($transaksi->pesanan)
                    <table class="table table-borderless mb-0">
                        <tr>
                            <th class="text-muted" width="140">No Pesanan</th>
                            <td>
                                <a href="{{ route('pesanan.show', $transaksi->pesanan->id) }}">
                                    <code class="font-weight-bold">{{ $transaksi->pesanan->no_pesanan }}</code>
                                </a>
                            </td>
                        </tr>
                        <tr>
                            <th class="text-muted">Pelanggan</th>
                            <td>
                                @if($transaksi->pesanan->pelanggan)
                                    <a href="{{ route('pelanggan.show', $transaksi->pesanan->pelanggan->id) }}">
                                        <strong>{{ $transaksi->pesanan->pelanggan->nama_pelanggan }}</strong>
                                    </a>
                                @else
                                    <span class="text-muted">-</span>
                                @endif
                            </td>
                        </tr>
                        <tr>
                            <th class="text-muted">No Meja</th>
                            <td><span class="badge badge-light border">Meja {{ $transaksi->pesanan->no_meja }}</span></td>
                        </tr>
                        <tr>
                            <th class="text-muted">Tipe</th>
                            <td>
                                @if($transaksi->pesanan->tipe_pesanan === 'Dine In')
                                    <span class="badge badge-primary">🍽 Dine In</span>
                                @elseif($transaksi->pesanan->tipe_pesanan === 'Take Away')
                                    <span class="badge badge-info">🥡 Take Away</span>
                                @else
                                    <span class="badge badge-warning">🚗 Delivery</span>
                                @endif
                            </td>
                        </tr>
                        <tr>
                            <th class="text-muted">Status Pesanan</th>
                            <td>
                                <span class="badge badge-{{
                                    $transaksi->pesanan->status === 'Selesai'   ? 'success' :
                                    ($transaksi->pesanan->status === 'Diproses' ? 'warning' :
                                    ($transaksi->pesanan->status === 'Pending'  ? 'secondary' : 'danger'))
                                }} badge-pill">{{ $transaksi->pesanan->status }}</span>
                            </td>
                        </tr>
                        <tr>
                            <th class="text-muted">Total Pesanan</th>
                            <td class="font-weight-bold text-primary">Rp {{ number_format($transaksi->pesanan->total_harga, 0, ',', '.') }}</td>
                        </tr>
                    </table>
                    <div class="mt-3">
                        <a href="{{ route('pesanan.show', $transaksi->pesanan->id) }}" class="btn btn-sm btn-outline-primary">
                            <i class="fas fa-eye mr-1"></i> Lihat Detail Pesanan
                        </a>
                    </div>
                @else
                    <p class="text-danger mb-0">
                        <i class="fas fa-exclamation-circle mr-1"></i>Pesanan terkait sudah dihapus.
                    </p>
                @endif
            </div>
        </div>

    </div>
</div>

@endsection
