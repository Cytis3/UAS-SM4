@extends('layouts.app')

@section('title', 'Detail Transaksi')
@section('page-title', 'Detail Transaksi')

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

        {{-- Info Struk / Transaksi --}}
        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">
                    <i class="fas fa-receipt mr-2"></i>Detail Transaksi
                </h6>
            </div>
            <div class="card-body">
                <table class="table table-borderless mb-0">
                    <tr>
                        <th class="text-muted" width="160">Kode Struk</th>
                        <td><code class="font-weight-bold">{{ $transaksi->kode_struk }}</code></td>
                    </tr>
                    <tr>
                        <th class="text-muted">Tanggal Transaksi</th>
                        <td>{{ $transaksi->tanggal_transaksi->format('d M Y, H:i') }}</td>
                    </tr>
                    <tr>
                        <th class="text-muted">Pelanggan</th>
                        <td>
                            @if($transaksi->pelanggan)
                                <a href="{{ route('pelanggan.show', $transaksi->pelanggan->id) }}">
                                    <strong>{{ $transaksi->pelanggan->nama_pelanggan }}</strong>
                                </a>
                            @else
                                <span class="text-danger"><i class="fas fa-exclamation-circle"></i> Pelanggan dihapus</span>
                            @endif
                        </td>
                    </tr>
                    <tr>
                        <th class="text-muted">Menu</th>
                        <td>
                            @if($transaksi->menu)
                                <a href="{{ route('menu.show', $transaksi->menu->id) }}">
                                    <strong>{{ $transaksi->menu->nama_menu }}</strong>
                                </a>
                                <br><small class="text-muted">Harga: Rp {{ number_format($transaksi->menu->harga, 0, ',', '.') }}</small>
                            @else
                                <span class="text-danger"><i class="fas fa-exclamation-circle"></i> Menu dihapus</span>
                            @endif
                        </td>
                    </tr>
                    <tr>
                        <th class="text-muted">Jumlah</th>
                        <td><span class="badge badge-primary font-weight-bold" style="font-size:14px;">{{ $transaksi->jumlah }}x</span></td>
                    </tr>
                    <tr>
                        <th class="text-muted">Total Harga</th>
                        <td><h5 class="text-success font-weight-bold mb-0">Rp {{ number_format($transaksi->total_harga, 0, ',', '.') }}</h5></td>
                    </tr>
                    <tr>
                        <th class="text-muted">Dibuat pada</th>
                        <td>{{ $transaksi->created_at->format('d M Y, H:i') }}</td>
                    </tr>
                    <tr>
                        <th class="text-muted">Diperbarui pada</th>
                        <td>{{ $transaksi->updated_at->format('d M Y, H:i') }}</td>
                    </tr>
                </table>
            </div>
        </div>

    </div>
</div>

@endsection
