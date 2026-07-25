{{-- resources/views/dashboard.blade.php --}}
@extends('layouts.app')

@section('title', 'Dashboard')
@section('page-title', 'Dashboard')

@section('content')

{{-- Baris Kartu Statistik --}}
<div class="row">

    {{-- Kartu: Total Pelanggan --}}
    <div class="col-xl-4 col-md-6 mb-4">
        <div class="card border-left-info shadow h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-info text-uppercase mb-1">
                            Total Pelanggan
                        </div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800">
                            {{ $totalPelanggan }}
                        </div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-users fa-2x text-gray-300"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Kartu: Total Pesanan --}}
    <div class="col-xl-4 col-md-6 mb-4">
        <div class="card border-left-primary shadow h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                            Total Pesanan
                        </div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800">
                            {{ $totalPesanan }}
                        </div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-clipboard-list fa-2x text-gray-300"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Kartu: Total Transaksi --}}
    <div class="col-xl-4 col-md-6 mb-4">
        <div class="card border-left-success shadow h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                            Total Transaksi
                        </div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800">
                            {{ $totalTransaksi }}
                        </div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-money-bill-wave fa-2x text-gray-300"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

</div>

{{-- Tabel Pesanan Terbaru --}}
<div class="card shadow mb-4">
    <div class="card-header py-3 d-flex justify-content-between align-items-center">
        <h6 class="m-0 font-weight-bold text-primary">
            <i class="fas fa-shopping-cart mr-2"></i>Pesanan Terbaru
        </h6>
        <a href="{{ route('pesanan.index') }}" class="btn btn-sm btn-primary">
            Lihat Semua
        </a>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered table-hover">
                <thead class="thead-light">
                    <tr>
                        <th>No Pesanan</th>
                        <th>Nama Pelanggan</th>
                        <th>No Meja</th>
                        <th>Tipe Pesanan</th>
                        <th>Total Harga</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($pesananTerbaru as $pesanan)
                    <tr>
                        <td>{{ $pesanan->no_pesanan }}</td>
                        <td>
                            {{ $pesanan->pelanggan->nama_pelanggan ?? 'Umum / Guest' }}

                            {{-- Menampilkan tipe pelanggan dari nilai ENUM jika data pelanggan ada --}}
                            @if($pesanan->pelanggan)
                                <br>
                                <small class="text-muted">
                                    <i class="fas {{ $pesanan->pelanggan->tipe_pelanggan === 'Member' ? 'fa-star text-warning' : 'fa-user' }}"></i>
                                    {{ $pesanan->pelanggan->tipe_pelanggan }}
                                </small>
                            @endif
                        </td>
                        <td>{{ $pesanan->no_meja }}</td>

                        {{-- Menampilkan nilai ENUM tipe pesanan (Dine In / Take Away) --}}
                        <td>
                            <span class="badge badge-light border">
                                {{ $pesanan->tipe_pesanan }}
                            </span>
                        </td>

                        <td>Rp {{ number_format($pesanan->total_harga, 0, ',', '.') }}</td>

                        <td>
                            {{-- Logika warna sesuai dengan nilai pasti ENUM status pesanan --}}
                            <span class="badge badge-{{
                                $pesanan->status === 'Selesai' ? 'success' :
                                ($pesanan->status === 'Diproses' ? 'warning' :
                                ($pesanan->status === 'Pending' ? 'secondary' : 'danger'))
                            }}">
                                {{ $pesanan->status }}
                            </span>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="text-center text-muted">
                            Belum ada data pesanan.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>7
    </div>
</div>

@endsection
