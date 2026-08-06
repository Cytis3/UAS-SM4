@extends('layouts.app')

@section('title', 'Detail Menu')
@section('page-title', 'Detail Menu')

@section('page-action')
    <div>
        <a href="{{ route('menu.edit', $menu->id) }}" class="btn btn-sm btn-warning">
            <i class="fas fa-edit mr-1"></i> Edit
        </a>
        <a href="{{ route('menu.index') }}" class="btn btn-sm btn-secondary">
            <i class="fas fa-arrow-left mr-1"></i> Kembali
        </a>
    </div>
@endsection

@section('content')

<div class="row">
    <div class="col-lg-5 mb-4">
        <div class="card shadow h-100">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">
                    <i class="fas fa-hamburger mr-2"></i>Informasi Menu
                </h6>
            </div>
            <div class="card-body text-center">
                @if($menu->gambar)
                    <img src="{{ asset('storage/' . $menu->gambar) }}" alt="{{ $menu->nama_menu }}" class="img-fluid rounded mb-3" style="max-height: 250px;">
                @else
                    <div class="bg-light rounded d-flex align-items-center justify-content-center mb-3" style="height: 250px;">
                        <span class="text-muted"><i class="fas fa-image fa-3x"></i><br>Tidak ada gambar</span>
                    </div>
                @endif

                <h4 class="font-weight-bold">{{ $menu->nama_menu }}</h4>
                <h5 class="text-primary font-weight-bold">{{ $menu->harga_format }}</h5>
            </div>
        </div>
    </div>

    <div class="col-lg-7 mb-4">
        <div class="card shadow h-100">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">
                    <i class="fas fa-chart-bar mr-2"></i>Statistik Penjualan
                </h6>
            </div>
            <div class="card-body">
                <table class="table table-borderless mb-0">
                    <tr>
                        <th class="text-muted" width="150">Terjual sebanyak</th>
                        <td>: {{ $menu->transaksis->sum('jumlah') }} porsi</td>
                    </tr>
                    <tr>
                        <th class="text-muted">Total Pendapatan</th>
                        <td>: Rp {{ number_format($menu->transaksis->sum('total_harga'), 0, ',', '.') }}</td>
                    </tr>
                    <tr>
                        <th class="text-muted">Dibuat pada</th>
                        <td>: {{ $menu->created_at->format('d M Y, H:i') }}</td>
                    </tr>
                    <tr>
                        <th class="text-muted">Diperbarui pada</th>
                        <td>: {{ $menu->updated_at->format('d M Y, H:i') }}</td>
                    </tr>
                </table>
            </div>
        </div>
    </div>
</div>

@endsection
