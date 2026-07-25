@extends('layouts.app')

@section('title', 'Edit Pelanggan')
@section('page-title', 'Edit Pelanggan')

@section('content')
<div class="row">
    <div class="col-lg-8">
        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Form Edit Pelanggan</h6>
            </div>
            <div class="card-body">
                <form action="{{ route('pelanggan.update', $pelanggan->id) }}" method="POST">
                    @csrf
                    @method('PUT')
                    
                    <div class="form-group">
                        <label for="kode_pelanggan">Kode Pelanggan <span class="text-danger">*</span></label>
                        <input type="text" class="form-control @error('kode_pelanggan') is-invalid @enderror" id="kode_pelanggan" name="kode_pelanggan" value="{{ old('kode_pelanggan', $pelanggan->kode_pelanggan) }}" required maxlength="15">
                        @error('kode_pelanggan')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="nama_pelanggan">Nama Pelanggan <span class="text-danger">*</span></label>
                        <input type="text" class="form-control @error('nama_pelanggan') is-invalid @enderror" id="nama_pelanggan" name="nama_pelanggan" value="{{ old('nama_pelanggan', $pelanggan->nama_pelanggan) }}" required maxlength="100">
                        @error('nama_pelanggan')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="no_telpon">No. Telepon</label>
                        <input type="text" class="form-control @error('no_telpon') is-invalid @enderror" id="no_telpon" name="no_telpon" value="{{ old('no_telpon', $pelanggan->no_telpon) }}" maxlength="20">
                        @error('no_telpon')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="tipe_pelanggan">Tipe Pelanggan <span class="text-danger">*</span></label>
                        <select class="form-control @error('tipe_pelanggan') is-invalid @enderror" id="tipe_pelanggan" name="tipe_pelanggan" required>
                            <option value="">-- Pilih Tipe --</option>
                            <option value="Umum" {{ old('tipe_pelanggan', $pelanggan->tipe_pelanggan) == 'Umum' ? 'selected' : '' }}>Umum</option>
                            <option value="Member" {{ old('tipe_pelanggan', $pelanggan->tipe_pelanggan) == 'Member' ? 'selected' : '' }}>Member</option>
                            <option value="VIP" {{ old('tipe_pelanggan', $pelanggan->tipe_pelanggan) == 'VIP' ? 'selected' : '' }}>VIP</option>
                        </select>
                        @error('tipe_pelanggan')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="status">Status <span class="text-danger">*</span></label>
                        <select class="form-control @error('status') is-invalid @enderror" id="status" name="status" required>
                            <option value="Aktif" {{ old('status', $pelanggan->status) == 'Aktif' ? 'selected' : '' }}>Aktif</option>
                            <option value="Nonaktif" {{ old('status', $pelanggan->status) == 'Nonaktif' ? 'selected' : '' }}>Nonaktif</option>
                        </select>
                        @error('status')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <button type="submit" class="btn btn-primary">Update</button>
                    <a href="{{ route('pelanggan.index') }}" class="btn btn-secondary">Kembali</a>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
