@extends('layouts.app')

@section('content')
<div class="page-header">
    <h1>Catat Tamu Baru</h1>
    <p>Formulir kedatangan tamu mitra kerja</p>
</div>

<div class="form-card">
    <form action="{{ route('tamu.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        
        <div class="form-group">
            <label>Sektor Tujuan *</label>
            <select name="sector_id" class="form-control" required>
                @if(Auth::user()->role !== 'sector_head')
                    <option value="">-- Pilih Sektor --</option>
                @endif
                @foreach($sectors as $sector)
                    <option value="{{ $sector->id }}" {{ $selectedSector == $sector->id ? 'selected' : '' }}>
                        {{ $sector->nama_sector }}
                    </option>
                @endforeach
            </select>
        </div>

        <div style="display: flex; gap: 20px;">
            <div class="form-group" style="flex: 3;">
                <label>Nama Tamu *</label>
                <input type="text" name="nama_tamu" class="form-control" value="{{ old('nama_tamu') }}" required>
            </div>
            <div class="form-group" style="flex: 1;">
                <label>Jumlah Orang *</label>
                <input type="number" name="jumlah_tamu" class="form-control" value="{{ old('jumlah_tamu', 1) }}" min="1" required>
            </div>
        </div>

        <div class="form-group">
            <label>Instansi / Perusahaan</label>
            <input type="text" name="instansi" class="form-control" value="{{ old('instansi') }}">
        </div>

        <div style="display: flex; gap: 20px;">
            <div class="form-group" style="flex: 1;">
                <label>Jabatan</label>
                <input type="text" name="jabatan" class="form-control" value="{{ old('jabatan') }}">
            </div>
            <div class="form-group" style="flex: 1;">
                <label>No. HP / Kontak</label>
                <input type="text" name="no_hp" class="form-control" value="{{ old('no_hp') }}">
            </div>
        </div>

        <div class="form-group">
            <label>Alamat</label>
            <textarea name="alamat" class="form-control" rows="2">{{ old('alamat') }}</textarea>
        </div>

        <div class="form-group">
            <label>Keperluan Kunjungan *</label>
            <textarea name="keperluan" class="form-control" rows="4" required>{{ old('keperluan') }}</textarea>
        </div>

        <div style="display: flex; gap: 20px;">
            <div class="form-group" style="flex: 1;">
                <label>Waktu Masuk *</label>
                <input type="datetime-local" name="waktu_masuk" class="form-control" value="{{ old('waktu_masuk', now()->format('Y-m-d\TH:i')) }}" required>
            </div>
            
            <div class="form-group" style="flex: 1;">
                <label>Foto Tamu (Opsional)</label>
                <input type="file" name="foto" class="form-control" accept="image/*">
                <small style="color: #666; display: block; margin-top: 5px;">Format: JPG, PNG. Maksimal: 2MB.</small>
            </div>
        </div>

        <div style="margin-top: 30px; display: flex; gap: 10px;">
            <button type="submit" class="btn btn-primary">Simpan Data Tamu</button>
            <a href="{{ route('tamu.index') }}" class="btn" style="background: #e2e8f0; color: #333;">Batal</a>
        </div>
    </form>
</div>
@endsection
