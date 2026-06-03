@extends('layouts.app')

@section('content')
<div class="page-header">
    <h1>Edit Data Tamu</h1>
    <p>Perbarui informasi kunjungan: {{ $tamu->nama_tamu }}</p>
</div>

<div class="form-card">
    <form action="{{ route('tamu.update', $tamu) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        
        <div class="form-group">
            <label>Status Kunjungan *</label>
            <select name="status" class="form-control" required>
                <option value="menunggu" {{ old('status', $tamu->status) == 'menunggu' ? 'selected' : '' }}>Menunggu</option>
                <option value="sedang_bertemu" {{ old('status', $tamu->status) == 'sedang_bertemu' ? 'selected' : '' }}>Sedang Bertemu</option>
                <option value="selesai" {{ old('status', $tamu->status) == 'selesai' ? 'selected' : '' }}>Selesai</option>
            </select>
        </div>

        <div class="form-group">
            <label>Sektor Tujuan *</label>
            <select name="sector_id" class="form-control" required>
                @foreach($sectors as $sector)
                    <option value="{{ $sector->id }}" {{ old('sector_id', $tamu->sector_id) == $sector->id ? 'selected' : '' }}>
                        {{ $sector->nama_sector }}
                    </option>
                @endforeach
            </select>
        </div>

        <div style="display: flex; gap: 20px;">
            <div class="form-group" style="flex: 3;">
                <label>Nama Tamu *</label>
                <input type="text" name="nama_tamu" class="form-control" value="{{ old('nama_tamu', $tamu->nama_tamu) }}" required>
            </div>
            <div class="form-group" style="flex: 1;">
                <label>Jumlah Orang *</label>
                <input type="number" name="jumlah_tamu" class="form-control" value="{{ old('jumlah_tamu', $tamu->jumlah_tamu ?? 1) }}" min="1" required>
            </div>
        </div>

        <div class="form-group">
            <label>Instansi / Perusahaan</label>
            <input type="text" name="instansi" class="form-control" value="{{ old('instansi', $tamu->instansi) }}">
        </div>

        <div style="display: flex; gap: 20px;">
            <div class="form-group" style="flex: 1;">
                <label>Jabatan</label>
                <input type="text" name="jabatan" class="form-control" value="{{ old('jabatan', $tamu->jabatan) }}">
            </div>
            <div class="form-group" style="flex: 1;">
                <label>No. HP / Kontak</label>
                <input type="text" name="no_hp" class="form-control" value="{{ old('no_hp', $tamu->no_hp) }}">
            </div>
        </div>

        <div class="form-group">
            <label>Alamat</label>
            <textarea name="alamat" class="form-control" rows="2">{{ old('alamat', $tamu->alamat) }}</textarea>
        </div>

        <div class="form-group">
            <label>Keperluan Kunjungan *</label>
            <textarea name="keperluan" class="form-control" rows="4" required>{{ old('keperluan', $tamu->keperluan) }}</textarea>
        </div>

        <div style="display: flex; gap: 20px;">
            <div class="form-group" style="flex: 1;">
                <label>Waktu Masuk *</label>
                <input type="datetime-local" name="waktu_masuk" class="form-control" value="{{ old('waktu_masuk', $tamu->waktu_masuk->format('Y-m-d\TH:i')) }}" required>
            </div>
            
            <div class="form-group" style="flex: 1;">
                <label>Waktu Keluar</label>
                <input type="datetime-local" name="waktu_keluar" class="form-control" value="{{ old('waktu_keluar', $tamu->waktu_keluar ? $tamu->waktu_keluar->format('Y-m-d\TH:i') : '') }}">
            </div>
        </div>

        <div class="form-group">
            <label>Foto Tamu (Opsional)</label>
            @if($tamu->foto)
                <div style="margin-bottom: 10px;">
                    <img src="{{ asset($tamu->foto) }}" alt="Foto Tamu" style="height: 100px; border-radius: 5px; object-fit: cover;">
                </div>
            @endif
            <input type="file" name="foto" class="form-control" accept="image/*">
            <small style="color: #666; display: block; margin-top: 5px;">Format: JPG, PNG. Maksimal: 2MB. Biarkan kosong jika tidak ingin mengubah foto.</small>
        </div>

        <div style="margin-top: 30px; display: flex; gap: 10px;">
            <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
            <a href="{{ route('tamu.show', $tamu) }}" class="btn" style="background: #e2e8f0; color: #333;">Batal</a>
        </div>
    </form>
</div>
@endsection
