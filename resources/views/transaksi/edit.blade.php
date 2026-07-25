@extends('layouts.app')

@section('title', 'Edit Transaksi (Item Pesanan)')
@section('page-title', 'Edit Transaksi')

@section('content')
<div class="row">
    <div class="col-lg-8">
        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Form Edit Item Transaksi</h6>
            </div>
            <div class="card-body">
                <form action="{{ route('transaksi.update', $transaksi->id) }}" method="POST">
                    @csrf
                    @method('PUT')
                    
                    <div class="form-group">
                        <label for="pesanans_id">Pilih Pesanan (Nomor Meja) <span class="text-danger">*</span></label>
                        <select class="form-control @error('pesanans_id') is-invalid @enderror" id="pesanans_id" name="pesanans_id" required>
                            <option value="">-- Pilih Pesanan Aktif --</option>
                            @foreach($pesanans as $pesanan)
                                <option value="{{ $pesanan->id }}" {{ old('pesanans_id', $transaksi->pesanans_id) == $pesanan->id ? 'selected' : '' }}>
                                    {{ $pesanan->no_pesanan }} - Meja {{ $pesanan->no_meja }} ({{ $pesanan->pelanggan->nama_pelanggan ?? 'Umum' }})
                                </option>
                            @endforeach
                        </select>
                        @error('pesanans_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="row">
                        <div class="col-md-6 form-group">
                            <label for="kode_menu">Kode Menu <span class="text-danger">*</span></label>
                            <input type="text" class="form-control @error('kode_menu') is-invalid @enderror" id="kode_menu" name="kode_menu" value="{{ old('kode_menu', $transaksi->kode_menu) }}" required maxlength="20">
                            @error('kode_menu')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6 form-group">
                            <label for="kategori_menu">Kategori Menu</label>
                            <input type="text" class="form-control @error('kategori_menu') is-invalid @enderror" id="kategori_menu" name="kategori_menu" value="{{ old('kategori_menu', $transaksi->kategori_menu) }}" maxlength="255">
                            @error('kategori_menu')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="nama_menu">Nama Menu <span class="text-danger">*</span></label>
                        <input type="text" class="form-control @error('nama_menu') is-invalid @enderror" id="nama_menu" name="nama_menu" value="{{ old('nama_menu', $transaksi->nama_menu) }}" required maxlength="100">
                        @error('nama_menu')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="row">
                        <div class="col-md-6 form-group">
                            <label for="harga_satuan">Harga Satuan <span class="text-danger">*</span></label>
                            <input type="number" step="0.01" class="form-control @error('harga_satuan') is-invalid @enderror" id="harga_satuan" name="harga_satuan" value="{{ old('harga_satuan', $transaksi->harga_satuan) }}" required min="0">
                            @error('harga_satuan')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6 form-group">
                            <label for="jumlah">Jumlah (Qty) <span class="text-danger">*</span></label>
                            <input type="number" class="form-control @error('jumlah') is-invalid @enderror" id="jumlah" name="jumlah" value="{{ old('jumlah', $transaksi->jumlah) }}" required min="1">
                            @error('jumlah')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="alert alert-info">
                        <i class="fas fa-info-circle"></i> Subtotal akan dihitung ulang secara otomatis saat disimpan.
                    </div>

                    <button type="submit" class="btn btn-primary">Update</button>
                    <a href="{{ route('transaksi.index') }}" class="btn btn-secondary">Kembali</a>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
