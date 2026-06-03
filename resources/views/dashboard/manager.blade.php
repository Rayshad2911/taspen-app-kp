@extends('layouts.app')
@section('content')
<div style="margin-bottom: 40px; padding: 40px; border-radius: 24px; background: linear-gradient(135deg, var(--taspen-blue) 0%, var(--taspen-blue-dark) 100%); color: white; position: relative; overflow: hidden; box-shadow: 0 10px 30px rgba(10, 61, 98, 0.2);">
    <div style="position: absolute; top: -50px; right: -50px; width: 200px; height: 200px; background: radial-gradient(circle, rgba(212, 175, 55, 0.2) 0%, transparent 60%); border-radius: 50%;"></div>
    <h1 style="font-size: 36px; font-weight: 800; margin-bottom: 8px; letter-spacing: -1px;">Halo, {{ Auth::user()->nama }} </h1>
    <p style="font-size: 16px; opacity: 0.9; font-weight: 400;">Selamat datang di panel monitoring Branch Manager PT TASPEN (Persero) Kantor Cabang Palembang.</p>
</div>

<div class="stats-grid">
    <div class="stat-card">
        <h3>Total Tamu</h3>
        <p class="stat-number">{{ $totalTamu ?? 0 }}</p>
    </div>
    <div class="stat-card">
        <h3>Total Agenda</h3>
        <p class="stat-number">{{ $totalAgenda ?? 0 }}</p>
    </div>
    <div class="stat-card" style="border-top-color: #e74c3c;">
        <h3>Agenda Menunggu</h3>
        <p class="stat-number" style="color: #e74c3c;">{{ $agendaMenunggu ?? 0 }}</p>
    </div>
    <div class="stat-card" style="border-top-color: #2ecc71;">
        <h3>Agenda Disetujui</h3>
        <p class="stat-number" style="color: #2ecc71;">{{ $agendaDisetujui ?? 0 }}</p>
    </div>
</div>

<div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(400px, 1fr)); gap: 24px; margin-top: 30px;">
    <!-- Agenda Menunggu Approval -->
    <div class="stat-card" style="margin-top: 0; padding: 30px; display: block; border-top: 4px solid #e74c3c;">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
            <h3 style="color: var(--taspen-blue); margin: 0; letter-spacing: 0;">Butuh Persetujuan Anda</h3>
            <a href="{{ route('agenda.index', ['status' => 'menunggu']) }}" style="font-size: 13px; font-weight: 600; color: var(--taspen-gold); text-decoration: none;">Lihat Semua &rarr;</a>
        </div>
        @php
            $pendingAgenda = \App\Models\Agenda::with('sector')->where('status_approval', 'menunggu')->latest()->limit(5)->get();
        @endphp
        @forelse($pendingAgenda as $a)
            <div style="padding: 15px 10px; border-bottom: 1px solid #eee; display: flex; justify-content: space-between; align-items: center;">
                <div>
                    <strong>{{ $a->judul }}</strong><br>
                    <small style="color: #666;">{{ $a->sector->nama_sector }} | {{ $a->tanggal_mulai->format('d/m/Y H:i') }}</small>
                </div>
                <a href="{{ route('agenda.show', $a) }}" class="btn btn-sm btn-info" style="background: #17a2b8; border-radius: 6px; color: white; text-decoration: none; padding: 6px 12px; font-size: 12px;">Review</a>
            </div>
        @empty
            <p style="text-align: center; color: #666; padding: 20px 0;">Tidak ada agenda yang menunggu persetujuan.</p>
        @endforelse
    </div>

    <!-- Jadwal BM Hari Ini -->
    <div class="stat-card" style="margin-top: 0; padding: 30px; display: block; border-top: 4px solid var(--taspen-gold); background: linear-gradient(to bottom, #fff, rgba(212, 175, 55, 0.05));">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
            <h3 style="color: var(--taspen-blue); margin: 0; letter-spacing: 0;">Jadwal Anda (Mendatang)</h3>
            <a href="{{ route('jadwal.manager') }}" style="font-size: 13px; font-weight: 600; color: var(--taspen-gold); text-decoration: none;">Lihat Lengkap &rarr;</a>
        </div>
        @php
            $jadwalHariIni = \App\Models\JadwalManager::where('status', 'akan_datang')
                ->whereDate('waktu_mulai', '>=', today())
                ->orderBy('waktu_mulai', 'asc')
                ->limit(5)
                ->get();
        @endphp
        @forelse($jadwalHariIni as $j)
            <div style="padding: 15px 10px; border-bottom: 1px dashed #ddd; display: flex; align-items: center; gap: 15px;">
                <div style="background: var(--taspen-blue); color: white; padding: 10px; border-radius: 10px; text-align: center; min-width: 60px;">
                    <strong style="display: block; font-size: 18px; line-height: 1;">{{ $j->waktu_mulai->format('d') }}</strong>
                    <small style="font-size: 10px; text-transform: uppercase;">{{ $j->waktu_mulai->format('M') }}</small>
                </div>
                <div>
                    <strong style="color: var(--taspen-blue);">{{ $j->judul }}</strong><br>
                    <small style="color: #666;">
                        ⏰ {{ $j->waktu_mulai->format('H:i') }} | 📍 {{ $j->lokasi ?? '-' }}
                    </small>
                </div>
            </div>
        @empty
            <div style="text-align: center; padding: 30px 0;">
                <svg width="40" height="40" fill="none" stroke="#ccc" viewBox="0 0 24 24" style="margin-bottom: 10px;"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                <p style="color: #666; margin: 0;">Tidak ada jadwal dalam waktu dekat.</p>
            </div>
        @endforelse
    </div>
</div>
@endsection