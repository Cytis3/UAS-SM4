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
                        <th class="text-muted">Nama Pelanggan</th>
                        <td><strong>{{ $pelanggan->nama_pelanggan }}</strong></td>
                    </tr>
                    <tr>
                        <th class="text-muted">No. Telepon</th>
                        <td>{{ $pelanggan->no_telpon ?? '-' }}</td>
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
                        <th class="text-muted">Total Transaksi</th>
                        <td>
                            <span class="badge badge-primary badge-pill font-weight-bold" style="font-size:14px;">
                                {{ $pelanggan->transaksis->count() }}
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
                    <i class="fas fa-chart-bar mr-2"></i>Ringkasan Transaksi
                </h6>
            </div>
            <div class="card-body">
                @php
                    $totalBelanja = $pelanggan->transaksis->sum('total_harga');
                    $totalItem = $pelanggan->transaksis->sum('jumlah');
                @endphp
                <div class="row text-center mb-4">
                    <div class="col-6">
                        <div class="border rounded py-3">
                            <div class="h4 font-weight-bold text-success mb-0">{{ $totalItem }}</div>
                            <small class="text-muted">Total Item Dibeli</small>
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

{{-- Tabel Riwayat Transaksi --}}
<div class="card shadow mb-4">
    <div class="card-header py-3 d-flex justify-content-between align-items-center">
        <h6 class="m-0 font-weight-bold text-primary">
            <i class="fas fa-receipt mr-2"></i>Riwayat Transaksi
        </h6>
        <a href="{{ route('transaksi.create') }}" class="btn btn-sm btn-primary">
            <i class="fas fa-plus mr-1"></i> Tambah Transaksi
        </a>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered table-hover">
                <thead class="thead-light">
                    <tr>
                        <th width="50">No</th>
                        <th>Kode Struk</th>
                        <th>Menu</th>
                        <th>Tanggal</th>
                        <th>Jumlah</th>
                        <th>Total Harga</th>
                        <th width="100">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($pelanggan->transaksis->sortByDesc('tanggal_transaksi') as $i => $transaksi)
                    <tr>
                        <td class="text-center">{{ $i + 1 }}</td>
                        <td><code>{{ $transaksi->kode_struk }}</code></td>
                        <td>{{ $transaksi->menu->nama_menu ?? '-' }}</td>
                        <td>{{ $transaksi->tanggal_transaksi->format('d M Y H:i') }}</td>
                        <td class="text-center">{{ $transaksi->jumlah }}</td>
                        <td class="text-right font-weight-bold">Rp {{ number_format($transaksi->total_harga, 0, ',', '.') }}</td>
                        <td class="text-center">
                            <a href="{{ route('transaksi.show', $transaksi->id) }}" class="btn btn-sm btn-info" title="Lihat Detail">
                                <i class="fas fa-eye"></i>
                            </a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="text-center text-muted py-4">
                            <i class="fas fa-inbox fa-2x mb-2 d-block"></i>
                            Pelanggan ini belum memiliki riwayat transaksi.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

@endsection
