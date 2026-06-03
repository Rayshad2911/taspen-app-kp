@extends('layouts.app')

@section('content')
<div class="page-header">
    <h1>Kelola Jadwal Branch Manager</h1>
    <p>Tambahkan dan atur jadwal khusus untuk Branch Manager.</p>
</div>

<div class="form-card" style="margin-top: 0; margin-bottom: 30px;">
    <h3 style="margin-bottom: 20px; color: var(--taspen-blue);">Tambah Jadwal Baru</h3>
    <form action="{{ route('jadwal.store') }}" method="POST">
        @csrf
        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
            <div class="form-group" style="margin-bottom: 0;">
                <label>Judul Kegiatan *</label>
                <input type="text" name="judul" class="form-control" required placeholder="Contoh: Rapat Koordinasi Kanwil">
            </div>
            <div class="form-group" style="margin-bottom: 0;">
                <label>Lokasi</label>
                <input type="text" name="lokasi" class="form-control" placeholder="Contoh: Ruang Rapat Lt. 2">
            </div>
            <div class="form-group" style="margin-bottom: 0;">
                <label>Waktu Mulai *</label>
                <input type="datetime-local" name="waktu_mulai" class="form-control" required>
            </div>
            <div class="form-group" style="margin-bottom: 0;">
                <label>Waktu Selesai</label>
                <input type="datetime-local" name="waktu_selesai" class="form-control">
            </div>
        </div>
        <div class="form-group" style="margin-top: 20px;">
            <label>Deskripsi Tambahan</label>
            <textarea name="deskripsi" class="form-control" rows="2" placeholder="Catatan atau keterangan kegiatan"></textarea>
        </div>
        <button type="submit" class="btn btn-primary">Simpan Jadwal</button>
    </form>
</div>

<div class="table-responsive">
    <table>
        <thead>
            <tr>
                <th>Waktu Pelaksanaan</th>
                <th>Kegiatan & Lokasi</th>
                <th>Status</th>
                <th>Aksi Pengingat</th>
                <th>Pengaturan</th>
            </tr>
        </thead>
        <tbody>
            @forelse($jadwals as $jadwal)
            <tr>
                <td>
                    <strong>{{ $jadwal->waktu_mulai->format('d/m/Y') }}</strong><br>
                    <small style="color: #666;">
                        {{ $jadwal->waktu_mulai->format('H:i') }}
                        {{ $jadwal->waktu_selesai ? ' - ' . $jadwal->waktu_selesai->format('H:i') : '' }}
                    </small>
                </td>
                <td>
                    <strong>{{ $jadwal->judul }}</strong><br>
                    <small style="color: #666;">📍 {{ $jadwal->lokasi ?? 'Tidak ada lokasi' }}</small>
                </td>
                <td>
                    <span class="badge {{ $jadwal->status_color }}">{{ $jadwal->status_label }}</span>
                </td>
                <td>
                    <form action="{{ route('jadwal.remind', $jadwal) }}" method="POST">
                        @csrf
                        <button type="submit" class="btn btn-sm" style="background: var(--taspen-gold); color: white;" onclick="return confirm('Kirim email pengingat jadwal ini ke Branch Manager?');">
                            <svg width="14" height="14" fill="none" stroke="currentColor" viewBox="0 0 24 24" style="vertical-align: middle; margin-right: 4px;"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                            Kirim Email
                        </button>
                    </form>
                </td>
                <td>
                    <div style="display: flex; gap: 5px;">
                        <form action="{{ route('jadwal.update', $jadwal) }}" method="POST">
                            @csrf @method('PUT')
                            <select name="status" onchange="this.form.submit()" style="padding: 5px; border-radius: 4px; border: 1px solid #ccc; font-size: 12px;">
                                <option value="akan_datang" {{ $jadwal->status == 'akan_datang' ? 'selected' : '' }}>Akan Datang</option>
                                <option value="selesai" {{ $jadwal->status == 'selesai' ? 'selected' : '' }}>Selesai</option>
                                <option value="dibatalkan" {{ $jadwal->status == 'dibatalkan' ? 'selected' : '' }}>Dibatalkan</option>
                            </select>
                        </form>
                        <form action="{{ route('jadwal.destroy', $jadwal) }}" method="POST" onsubmit="return confirm('Hapus jadwal ini?');">
                            @csrf @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-danger">Hapus</button>
                        </form>
                    </div>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="5" style="text-align: center; color: #666;">Belum ada jadwal yang ditambahkan.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>
<div style="margin-top: 20px;">
    {{ $jadwals->links() }}
</div>
@endsection
