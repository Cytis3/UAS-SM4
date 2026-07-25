@extends('layouts.app')

@section('title', 'Edit Pesanan')
@section('page-title', 'Edit Pesanan')

@section('content')
<div class="row">
    <div class="col-lg-8">
        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Form Edit Pesanan</h6>
            </div>
            <div class="card-body">
                <form action="{{ route('pesanan.update', $pesanan->id) }}" method="POST">
                    @csrf
                    @method('PUT')
                    
                    <div class="form-group">
                        <label for="no_pesanan">No. Pesanan <span class="text-danger">*</span></label>
                        <input type="text" class="form-control @error('no_pesanan') is-invalid @enderror" id="no_pesanan" name="no_pesanan" value="{{ old('no_pesanan', $pesanan->no_pesanan) }}" required maxlength="20">
                        @error('no_pesanan')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="pelanggans_id">Pelanggan <span class="text-danger">*</span></label>
                        <select class="form-control @error('pelanggans_id') is-invalid @enderror" id="pelanggans_id" name="pelanggans_id" required>
                            <option value="">-- Pilih Pelanggan --</option>
                            @foreach($pelanggans as $pelanggan)
                                <option value="{{ $pelanggan->id }}" {{ old('pelanggans_id', $pesanan->pelanggans_id) == $pelanggan->id ? 'selected' : '' }}>
                                    {{ $pelanggan->nama_pelanggan }} ({{ $pelanggan->kode_pelanggan }})
                                </option>
                            @endforeach
                        </select>
                        @error('pelanggans_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="row">
                        <div class="col-md-6 form-group">
                            <label for="no_meja">No. Meja <span class="text-danger">*</span></label>
                            <input type="text" class="form-control @error('no_meja') is-invalid @enderror" id="no_meja" name="no_meja" value="{{ old('no_meja', $pesanan->no_meja) }}" required maxlength="10">
                            @error('no_meja')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6 form-group">
                            <label for="tipe_pesanan">Tipe Pesanan <span class="text-danger">*</span></label>
                            <select class="form-control @error('tipe_pesanan') is-invalid @enderror" id="tipe_pesanan" name="tipe_pesanan" required>
                                <option value="Dine In" {{ old('tipe_pesanan', $pesanan->tipe_pesanan) == 'Dine In' ? 'selected' : '' }}>Dine In</option>
                                <option value="Take Away" {{ old('tipe_pesanan', $pesanan->tipe_pesanan) == 'Take Away' ? 'selected' : '' }}>Take Away</option>
                                <option value="Delivery" {{ old('tipe_pesanan', $pesanan->tipe_pesanan) == 'Delivery' ? 'selected' : '' }}>Delivery</option>
                            </select>
                            @error('tipe_pesanan')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 form-group">
                            <label for="status">Status <span class="text-danger">*</span></label>
                            <select class="form-control @error('status') is-invalid @enderror" id="status" name="status" required>
                                <option value="Pending" {{ old('status', $pesanan->status) == 'Pending' ? 'selected' : '' }}>Pending</option>
                                <option value="Diproses" {{ old('status', $pesanan->status) == 'Diproses' ? 'selected' : '' }}>Diproses</option>
                                <option value="Selesai" {{ old('status', $pesanan->status) == 'Selesai' ? 'selected' : '' }}>Selesai</option>
                                <option value="Dibatalkan" {{ old('status', $pesanan->status) == 'Dibatalkan' ? 'selected' : '' }}>Dibatalkan</option>
                            </select>
                            @error('status')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6 form-group">
                            <label for="total_harga">Total Harga</label>
                            <input type="number" step="0.01" class="form-control @error('total_harga') is-invalid @enderror" id="total_harga" name="total_harga" value="{{ old('total_harga', $pesanan->total_harga) }}">
                            @error('total_harga')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="metode_bayar">Metode Bayar</label>
                        <input type="text" class="form-control @error('metode_bayar') is-invalid @enderror" id="metode_bayar" name="metode_bayar" value="{{ old('metode_bayar', $pesanan->metode_bayar) }}" maxlength="20">
                        @error('metode_bayar')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="catatan">Catatan</label>
                        <textarea class="form-control @error('catatan') is-invalid @enderror" id="catatan" name="catatan" rows="3">{{ old('catatan', $pesanan->catatan) }}</textarea>
                        @error('catatan')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <button type="submit" class="btn btn-primary">Update</button>
                    <a href="{{ route('pesanan.index') }}" class="btn btn-secondary">Kembali</a>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
