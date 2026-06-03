@extends('layouts.app')

@section('content')
<div class="page-header">
    <h1>Buat Agenda Baru</h1>
    <p>Pengajuan kegiatan ke Branch Manager</p>
</div>

<div class="form-card">
    <form action="{{ route('agenda.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        
        <div class="form-group">
            <label>Judul Agenda *</label>
            <input type="text" name="judul" class="form-control" value="{{ old('judul') }}" required>
        </div>

        <div class="form-group">
            <label>Deskripsi Kegiatan</label>
            <textarea name="deskripsi" class="form-control" rows="4">{{ old('deskripsi') }}</textarea>
        </div>

        <div style="display: flex; gap: 20px;">
            <div class="form-group" style="flex: 1;">
                <label>Sektor Pelaksana *</label>
                <select name="sector_id" class="form-control" required>
                    <option value="">-- Pilih Sektor --</option>
                    @foreach($sectors as $sector)
                        <option value="{{ $sector->id }}" {{ old('sector_id') == $sector->id ? 'selected' : '' }}>
                            {{ $sector->nama_sector }}
                        </option>
                    @endforeach
                </select>
            </div>
            
            <div class="form-group" style="flex: 1;">
                <label>Jenis Agenda *</label>
                <select name="jenis_agenda" class="form-control" required>
                    <option value="internal" {{ old('jenis_agenda') == 'internal' ? 'selected' : '' }}>Internal</option>
                    <option value="eksternal" {{ old('jenis_agenda') == 'eksternal' ? 'selected' : '' }}>Eksternal</option>
                </select>
            </div>
        </div>

        <div class="form-group">
            <label>Kaitkan dengan Data Tamu (Opsional)</label>
            <select name="tamu_id" class="form-control">
                <option value="">-- Tidak Terkait Tamu --</option>
                @foreach($tamus as $t)
                    <option value="{{ $t->id }}" {{ old('tamu_id', $selectedTamu) == $t->id ? 'selected' : '' }}>
                        {{ $t->waktu_masuk->format('d/m/y') }} - {{ $t->nama_tamu }} ({{ $t->sector->nama_sector }})
                    </option>
                @endforeach
            </select>
            <small style="color: #666; display: block; margin-top: 5px;">Pilih data tamu jika agenda ini adalah kunjungan/pertemuan dengan tamu.</small>
        </div>

        <div style="display: flex; gap: 20px;">
            <div class="form-group" style="flex: 1;">
                <label>Waktu Mulai *</label>
                <input type="datetime-local" name="tanggal_mulai" class="form-control" value="{{ old('tanggal_mulai', now()->format('Y-m-d\TH:i')) }}" required>
            </div>
            
            <div class="form-group" style="flex: 1;">
                <label>Waktu Selesai</label>
                <input type="datetime-local" name="tanggal_selesai" class="form-control" value="{{ old('tanggal_selesai') }}">
            </div>
        </div>

        <div class="form-group">
            <label>Lokasi / Ruangan</label>
            <input type="text" name="lokasi" class="form-control" value="{{ old('lokasi') }}">
        </div>

        <div style="margin-top: 30px; padding: 25px; background: #f8fafc; border: 1px dashed #cbd5e1; border-radius: 15px;">
            <h3 style="color: #0a3d62; margin-bottom: 15px; font-size: 16px;">Lampirkan Berkas Utama (Opsional)</h3>
            <p style="font-size: 13px; color: #666; margin-bottom: 20px;">Anda bisa langsung melampirkan berkas pendukung (seperti Proposal atau Surat Masuk) di sini.</p>
            
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
                <div class="form-group">
                    <label>Jenis Dokumen</label>
                    <select name="jenis_dokumen" class="form-control">
                        <option value="proposal">Proposal</option>
                        <option value="surat_masuk">Surat Masuk</option>
                        <option value="surat_keluar">Surat Keluar</option>
                        <option value="arsip_lainnya">Arsip Lainnya</option>
                    </select>
                </div>
                <div class="form-group">
                    <label>Nomor Surat</label>
                    <input type="text" name="nomor_surat" class="form-control" placeholder="Contoh: 01/EXT/TASPEN/2026">
                </div>
            </div>

            <div class="form-group">
                <label>Judul / Nama File</label>
                <input type="text" name="judul_dokumen" class="form-control" placeholder="Contoh: Proposal Kegiatan Hari Bakti">
            </div>

            <div class="form-group" style="margin-bottom: 0;">
                <label>Upload File</label>
                <input type="file" name="file_dokumen" class="form-control" accept=".pdf,.doc,.docx,.jpg,.jpeg,.png">
                <small style="color: #666;">Format: PDF, Word, JPG, PNG. Maks: 5MB.</small>
            </div>
        </div>

        <div style="margin-top: 30px; display: flex; gap: 10px;">
            <button type="submit" class="btn btn-primary">Ajukan Agenda</button>
            <a href="{{ route('agenda.index') }}" class="btn" style="background: #e2e8f0; color: #333;">Batal</a>
        </div>
    </form>
</div>
@endsection
