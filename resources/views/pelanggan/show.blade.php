@extends('layouts.app')

@section('title', 'Detail Pelanggan')
@section('page-title', 'Detail Pelanggan')

@section('page-action')
    <div>
        <a href="{{ route('pelanggan.edit', $pelanggan->id) }}" class="btn btn-sm btn-warning">
            <i class="fas fa-edit mr-1"></i> Edit
        </a>
        <a href="{{ route('pelanggan.index') }}" class="btn btn-sm btn-secondary">
            <i class="fas fa-arrow-left mr-1"></i> Kembali
        </a>
    </div>
@endsection

@section('content')

{{-- Kartu Info Pelanggan --}}
<div class="row">
    <div class="col-lg-5 mb-4">
        <div class="card shadow h-100">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">
                    <i class="fas fa-user mr-2"></i>Informasi Pelanggan
                </h6>
            </div>
            <div class="card-body">
                <table class="table table-borderless mb-0">
                    <tr>
                        <th class="text-muted" width="140">Kode Pelanggan</th>
                        <td><code class="font-weight-bold">{{ $pelanggan->kode_pelanggan }}</code></td>
                    </tr>
                    <tr>
                        <th class="text-muted">Nama Pelanggan</th>
                        <td><strong>{{ $pelanggan->nama_pelanggan }}</strong></td>
                    </tr>
                    <tr>
                        <th class="text-muted">No. Telepon</th>
                        <td>{{ $pelanggan->no_telpon ?? '-' }}</td>
                    </tr>
                    <tr>
                        <th class="text-muted">Tipe</th>
                        <td>
                            @if($pelanggan->tipe_pelanggan === 'VIP')
                                <span class="badge badge-warning"><i class="fas fa-crown mr-1"></i>VIP</span>
                            @elseif($pelanggan->tipe_pelanggan === 'Member')
                                <span class="badge badge-info"><i class="fas fa-star mr-1"></i>Member</span>
                            @else
                                <span class="badge badge-secondary">Umum</span>
                            @endif
                        </td>
                    </tr>
                    <tr>
                        <th class="text-muted">Status</th>
                        <td>
                            <span class="badge badge-{{ $pelanggan->status === 'Aktif' ? 'success' : 'danger' }} badge-pill">
                                <i class="fas fa-circle mr-1" style="font-size:8px;"></i>
                                {{ $pelanggan->status }}
                            </span>
                        </td>
                    </tr>
                    <tr>
                        <th class="text-muted">Dibuat</th>
                        <td>{{ $pelanggan->created_at->format('d M Y, H:i') }}</td>
                    </tr>
                    <tr>
                        <th class="text-muted">Diperbarui</th>
                        <td>{{ $pelanggan->updated_at->format('d M Y, H:i') }}</td>
                    </tr>
                    <tr>
                        <th class="text-muted">Total Pesanan</th>
                        <td>
                            <span class="badge badge-primary badge-pill font-weight-bold" style="font-size:14px;">
                                {{ $pelanggan->pesanans->count() }}
                            </span>
                        </td>
                    </tr>
                </table>
            </div>
        </div>
    </div>

    <div class="col-lg-7 mb-4">
        <div class="card shadow h-100">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">
                    <i class="fas fa-chart-bar mr-2"></i>Ringkasan Pesanan
                </h6>
            </div>
            <div class="card-body">
                @php
                    $totalBelanja = $pelanggan->pesanans->sum('total_harga');
                    $selesai      = $pelanggan->pesanans->where('status', 'Selesai')->count();
                    $diproses     = $pelanggan->pesanans->where('status', 'Diproses')->count();
                    $pending      = $pelanggan->pesanans->where('status', 'Pending')->count();
                    $dibatalkan   = $pelanggan->pesanans->where('status', 'Dibatalkan')->count();
                @endphp
                <div class="row text-center">
                    <div class="col-6 col-md-3 mb-3">
                        <div class="border rounded py-3">
                            <div class="h4 font-weight-bold text-success mb-0">{{ $selesai }}</div>
                            <small class="text-muted">Selesai</small>
                        </div>
                    </div>
                    <div class="col-6 col-md-3 mb-3">
                        <div class="border rounded py-3">
                            <div class="h4 font-weight-bold text-warning mb-0">{{ $diproses }}</div>
                            <small class="text-muted">Diproses</small>
                        </div>
                    </div>
                    <div class="col-6 col-md-3 mb-3">
                        <div class="border rounded py-3">
                            <div class="h4 font-weight-bold text-secondary mb-0">{{ $pending }}</div>
                            <small class="text-muted">Pending</small>
                        </div>
                    </div>
                    <div class="col-6 col-md-3 mb-3">
                        <div class="border rounded py-3">
                            <div class="h4 font-weight-bold text-danger mb-0">{{ $dibatalkan }}</div>
                            <small class="text-muted">Dibatalkan</small>
                        </div>
                    </div>
                </div>
                <hr>
                <div class="text-center">
                    <p class="text-muted mb-1">Total Belanja Keseluruhan</p>
                    <h4 class="font-weight-bold text-primary">Rp {{ number_format($totalBelanja, 0, ',', '.') }}</h4>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Tabel Riwayat Pesanan --}}
<div class="card shadow mb-4">
    <div class="card-header py-3 d-flex justify-content-between align-items-center">
        <h6 class="m-0 font-weight-bold text-primary">
            <i class="fas fa-clipboard-list mr-2"></i>Riwayat Pesanan
        </h6>
        <a href="{{ route('pesanan.create') }}" class="btn btn-sm btn-primary">
            <i class="fas fa-plus mr-1"></i> Tambah Pesanan
        </a>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered table-hover">
                <thead class="thead-light">
                    <tr>
                        <th width="50">No</th>
                        <th>No Pesanan</th>
                        <th>No Meja</th>
                        <th>Tipe</th>
                        <th>Total Harga</th>
                        <th>Metode Bayar</th>
                        <th>Status</th>
                        <th width="100">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($pelanggan->pesanans->sortByDesc('created_at') as $i => $pesanan)
                    <tr>
                        <td class="text-center">{{ $i + 1 }}</td>
                        <td><code>{{ $pesanan->no_pesanan }}</code></td>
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
                        <td class="text-right font-weight-bold">Rp {{ number_format($pesanan->total_harga, 0, ',', '.') }}</td>
                        <td>{{ $pesanan->metode_bayar ?? '-' }}</td>
                        <td class="text-center">
                            <span class="badge badge-{{
                                $pesanan->status === 'Selesai'   ? 'success' :
                                ($pesanan->status === 'Diproses' ? 'warning' :
                                ($pesanan->status === 'Pending'  ? 'secondary' : 'danger'))
                            }}">{{ $pesanan->status }}</span>
                        </td>
                        <td class="text-center">
                            <a href="{{ route('pesanan.show', $pesanan->id) }}" class="btn btn-sm btn-info" title="Lihat Detail">
                                <i class="fas fa-eye"></i>
                            </a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" class="text-center text-muted py-4">
                            <i class="fas fa-inbox fa-2x mb-2 d-block"></i>
                            Pelanggan ini belum memiliki pesanan.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

@endsection
