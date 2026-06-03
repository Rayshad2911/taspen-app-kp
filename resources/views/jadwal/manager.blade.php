@extends('layouts.app')

@section('content')
<div class="page-header">
    <h1>Jadwal Kegiatan Saya</h1>
    <p>Daftar jadwal kegiatan dan agenda khusus Anda yang telah disusun oleh operator.</p>
</div>

<div class="stats-grid">
    <div class="stat-card" style="border-top-color: var(--taspen-gold);">
        <h3>Total Jadwal Anda</h3>
        <p class="stat-number">{{ $jadwals->count() }}</p>
    </div>
    <div class="stat-card" style="border-top-color: #3498db;">
        <h3>Akan Datang</h3>
        <p class="stat-number">{{ $jadwals->where('status', 'akan_datang')->count() }}</p>
    </div>
</div>

<div class="form-card" style="margin-top: 0; padding: 0; overflow: hidden;">
    <div class="table-responsive" style="border-radius: 0; border: none; box-shadow: none;">
        <table>
            <thead>
                <tr>
                    <th>Waktu Pelaksanaan</th>
                    <th>Kegiatan</th>
                    <th>Lokasi</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse($jadwals as $jadwal)
                <tr style="{{ $jadwal->waktu_mulai->isToday() ? 'background-color: rgba(212, 175, 55, 0.05); border-left: 4px solid var(--taspen-gold);' : '' }}">
                    <td>
                        <strong>{{ $jadwal->waktu_mulai->format('d F Y') }}</strong>
                        @if($jadwal->waktu_mulai->isToday())
                            <span class="badge badge-warning" style="margin-left: 8px; font-size: 10px; padding: 2px 6px;">HARI INI</span>
                        @endif
                        <br>
                        <small style="color: #666;">
                            Jam: {{ $jadwal->waktu_mulai->format('H:i') }} 
                            {{ $jadwal->waktu_selesai ? ' - ' . $jadwal->waktu_selesai->format('H:i') : '' }}
                        </small>
                    </td>
                    <td>
                        <strong style="color: var(--taspen-blue); font-size: 15px;">{{ $jadwal->judul }}</strong>
                        @if($jadwal->deskripsi)
                            <div style="font-size: 13px; color: #666; margin-top: 4px; border-top: 1px dashed #ddd; padding-top: 4px;">
                                {{ $jadwal->deskripsi }}
                            </div>
                        @endif
                    </td>
                    <td>
                        <span style="font-weight: 500;">📍 {{ $jadwal->lokasi ?? '-' }}</span>
                    </td>
                    <td>
                        <span class="badge {{ $jadwal->status_color }}">{{ $jadwal->status_label }}</span>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="4" style="text-align: center; color: #666; padding: 40px 0;">
                        Tidak ada jadwal kegiatan untuk Anda saat ini.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
