@extends('layouts.app')

@section('content')
<div class="page-header">
    <h1>Edit Agenda</h1>
    <p>Perbarui pengajuan kegiatan</p>
</div>

<div class="form-card">
    <form action="{{ route('agenda.update', $agenda) }}" method="POST">
        @csrf
        @method('PUT')
        
        <div class="form-group">
            <label>Judul Agenda *</label>
            <input type="text" name="judul" class="form-control" value="{{ old('judul', $agenda->judul) }}" required>
        </div>

        <div class="form-group">
            <label>Deskripsi Kegiatan</label>
            <textarea name="deskripsi" class="form-control" rows="4">{{ old('deskripsi', $agenda->deskripsi) }}</textarea>
        </div>

        <div style="display: flex; gap: 20px;">
            <div class="form-group" style="flex: 1;">
                <label>Sektor Pelaksana *</label>
                <select name="sector_id" class="form-control" required>
                    @foreach($sectors as $sector)
                        <option value="{{ $sector->id }}" {{ old('sector_id', $agenda->sector_id) == $sector->id ? 'selected' : '' }}>
                            {{ $sector->nama_sector }}
                        </option>
                    @endforeach
                </select>
            </div>
            
            <div class="form-group" style="flex: 1;">
                <label>Jenis Agenda *</label>
                <select name="jenis_agenda" class="form-control" required>
                    <option value="internal" {{ old('jenis_agenda', $agenda->jenis_agenda) == 'internal' ? 'selected' : '' }}>Internal</option>
                    <option value="eksternal" {{ old('jenis_agenda', $agenda->jenis_agenda) == 'eksternal' ? 'selected' : '' }}>Eksternal</option>
                </select>
            </div>
        </div>

        <div class="form-group">
            <label>Kaitkan dengan Data Tamu (Opsional)</label>
            <select name="tamu_id" class="form-control">
                <option value="">-- Tidak Terkait Tamu --</option>
                @foreach($tamus as $t)
                    <option value="{{ $t->id }}" {{ old('tamu_id', $agenda->tamu_id) == $t->id ? 'selected' : '' }}>
                        {{ $t->waktu_masuk->format('d/m/y') }} - {{ $t->nama_tamu }} ({{ $t->sector->nama_sector }})
                    </option>
                @endforeach
            </select>
        </div>

        <div style="display: flex; gap: 20px;">
            <div class="form-group" style="flex: 1;">
                <label>Waktu Mulai *</label>
                <input type="datetime-local" name="tanggal_mulai" class="form-control" value="{{ old('tanggal_mulai', $agenda->tanggal_mulai->format('Y-m-d\TH:i')) }}" required>
            </div>
            
            <div class="form-group" style="flex: 1;">
                <label>Waktu Selesai</label>
                <input type="datetime-local" name="tanggal_selesai" class="form-control" value="{{ old('tanggal_selesai', $agenda->tanggal_selesai ? $agenda->tanggal_selesai->format('Y-m-d\TH:i') : '') }}">
            </div>
        </div>

        <div class="form-group">
            <label>Lokasi / Ruangan</label>
            <input type="text" name="lokasi" class="form-control" value="{{ old('lokasi', $agenda->lokasi) }}">
        </div>

        <div style="margin-top: 30px; display: flex; gap: 10px;">
            <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
            <a href="{{ route('agenda.show', $agenda) }}" class="btn" style="background: #e2e8f0; color: #333;">Batal</a>
        </div>
    </form>
</div>
@endsection
