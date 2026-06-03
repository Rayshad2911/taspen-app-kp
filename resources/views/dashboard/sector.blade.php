@extends('layouts.app')
@section('content')
<div style="margin-bottom: 40px; padding: 40px; border-radius: 24px; background: linear-gradient(135deg, var(--taspen-blue) 0%, var(--taspen-blue-dark) 100%); color: white; position: relative; overflow: hidden; box-shadow: 0 10px 30px rgba(10, 61, 98, 0.2);">
    <div style="position: absolute; top: -50px; right: -50px; width: 200px; height: 200px; background: radial-gradient(circle, rgba(212, 175, 55, 0.2) 0%, transparent 60%); border-radius: 50%;"></div>
    <h1 style="font-size: 36px; font-weight: 800; margin-bottom: 8px; letter-spacing: -1px;">Halo, {{ Auth::user()->nama }} </h1>
    <p style="font-size: 16px; opacity: 0.9; font-weight: 400;">Selamat bertugas di Sektor {{ Auth::user()->sector->nama_sector }} PT TASPEN (Persero) Kantor Cabang Palembang.</p>
</div>
<div class="stats-grid">
    <div class="stat-card">
        <h3>Total Tamu Sektor</h3>
        <p class="stat-number">{{ $totalTamu }}</p>
    </div>
    <div class="stat-card">
        <h3>Total Agenda</h3>
        <p class="stat-number">{{ $totalAgenda }}</p>
    </div>
    <div class="stat-card">
        <h3>Agenda Menunggu</h3>
        <p class="stat-number">{{ $agendaMenunggu }}</p>
    </div>
</div>

<div class="form-card" style="margin-top: 30px;">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 15px;">
        <h3 style="color: #0a3d62;">Kunjungan Tamu Sektor Hari Ini</h3>
        <a href="{{ route('tamu.create') }}" class="btn btn-sm btn-primary">+ Catat Tamu</a>
    </div>
    @php
        $tamuHariIni = \App\Models\Tamu::where('sector_id', Auth::user()->sector_id)
            ->whereDate('waktu_masuk', today())
            ->latest()
            ->get();
    @endphp
    
    <div class="table-responsive">
        <table>
            <thead>
                <tr>
                    <th>Waktu</th>
                    <th>Nama Tamu</th>
                    <th>Instansi</th>
                    <th>Keperluan</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse($tamuHariIni as $t)
                <tr>
                    <td>{{ $t->waktu_masuk->format('H:i') }}</td>
                    <td><a href="{{ route('tamu.show', $t) }}" style="text-decoration: none; font-weight: 600;">{{ $t->nama_tamu }}</a></td>
                    <td>{{ $t->instansi ?? '-' }}</td>
                    <td>{{ Str::limit($t->keperluan, 40) }}</td>
                    <td><span class="badge {{ $t->statusClass() }}">{{ $t->statusLabel() }}</span></td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" style="text-align: center;">Belum ada tamu hari ini.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection