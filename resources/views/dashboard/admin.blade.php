@extends('layouts.app')
@section('content')
<div style="margin-bottom: 40px; padding: 40px; border-radius: 24px; background: linear-gradient(135deg, var(--taspen-blue) 0%, var(--taspen-blue-dark) 100%); color: white; position: relative; overflow: hidden; box-shadow: 0 10px 30px rgba(10, 61, 98, 0.2);">
    <div style="position: absolute; top: -50px; right: -50px; width: 200px; height: 200px; background: radial-gradient(circle, rgba(212, 175, 55, 0.2) 0%, transparent 60%); border-radius: 50%;"></div>
    <h1 style="font-size: 36px; font-weight: 800; margin-bottom: 8px; letter-spacing: -1px;">Halo, {{ Auth::user()->nama }}</h1>
    <p style="font-size: 16px; opacity: 0.9; font-weight: 400;">Selamat datang di Panel Administrasi PT TASPEN (Persero) Kantor Cabang Palembang. Berikut ringkasan hari ini.</p>
</div>

<div class="stats-grid">
    <div class="stat-card">
        <h3>Total Tamu</h3>
        <p class="stat-number">{{ $totalTamu }}</p>
    </div>
    <div class="stat-card">
        <h3>Tamu Hari Ini</h3>
        <p class="stat-number">{{ $tamuHariIni }}</p>
    </div>
    <div class="stat-card">
        <h3>Total Agenda</h3>
        <p class="stat-number">{{ $totalAgenda }}</p>
    </div>
    <div class="stat-card">
        <h3>Total User</h3>
        <p class="stat-number">{{ $totalUser }}</p>
    </div>
</div>

<!-- Grafik Tren Tamu -->
<div class="stat-card" style="margin-top: 30px; padding: 30px; display: block;">
    <h3 style="color: var(--taspen-blue); margin-bottom: 20px; letter-spacing: 0;">Tren Kedatangan Tamu (7 Hari Terakhir)</h3>
    <div style="height: 300px; position: relative;">
        <canvas id="guestChart"></canvas>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const ctx = document.getElementById('guestChart').getContext('2d');
    new Chart(ctx, {
        type: 'line',
        data: {
            labels: {!! json_encode($chartLabels) !!},
            datasets: [{
                label: 'Jumlah Tamu',
                data: {!! json_encode($chartData) !!},
                borderColor: '#d4af37',
                backgroundColor: 'rgba(212, 175, 55, 0.1)',
                borderWidth: 3,
                fill: true,
                tension: 0.4,
                pointBackgroundColor: '#0a3d62',
                pointBorderColor: '#fff',
                pointRadius: 5
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { display: false }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: { stepSize: 1, color: '#64748b' },
                    grid: { color: 'rgba(0,0,0,0.05)' }
                },
                x: {
                    ticks: { color: '#64748b' },
                    grid: { display: false }
                }
            }
        }
    });
});
</script>

<div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(400px, 1fr)); gap: 24px; margin-top: 30px;">
    <!-- Recent Tamu -->
    <div class="stat-card" style="margin-top: 0; padding: 30px; display: block;">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
            <h3 style="color: var(--taspen-blue); margin: 0; letter-spacing: 0;">Tamu Terbaru (Hari Ini)</h3>
            <a href="{{ route('tamu.index') }}" style="font-size: 13px; font-weight: 600; color: var(--taspen-gold); text-decoration: none;">Lihat Semua &rarr;</a>
        </div>
        @php
            $recentTamu = \App\Models\Tamu::with('sector')->whereDate('waktu_masuk', today())->latest()->limit(5)->get();
        @endphp
        @forelse($recentTamu as $t)
            <div style="padding: 12px; border-bottom: 1px solid #eee; display: flex; justify-content: space-between; align-items: center;">
                <div>
                    <strong>{{ $t->nama_tamu }}</strong><br>
                    <small style="color: #666;">Ke: {{ $t->sector->nama_sector }} ({{ $t->waktu_masuk->format('H:i') }})</small>
                </div>
                <span class="badge {{ $t->statusClass() }}">{{ $t->statusLabel() }}</span>
            </div>
        @empty
            <p style="text-align: center; color: #666; padding: 20px 0;">Belum ada tamu hari ini.</p>
        @endforelse
    </div>

    <!-- Agenda Menunggu -->
    <div class="stat-card" style="margin-top: 0; padding: 30px; display: block; border-top: 4px solid #e74c3c;">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
            <h3 style="color: var(--taspen-blue); margin: 0; letter-spacing: 0;">Menunggu Approval</h3>
            <a href="{{ route('agenda.index', ['status' => 'menunggu']) }}" style="font-size: 13px; font-weight: 600; color: var(--taspen-gold); text-decoration: none;">Lihat Semua &rarr;</a>
        </div>
        @php
            $agendaMenunggu = \App\Models\Agenda::with('sector')->where('status_approval', 'menunggu')->latest()->limit(5)->get();
        @endphp
        @forelse($agendaMenunggu as $a)
            <div style="padding: 12px; border-bottom: 1px solid #eee; display: flex; justify-content: space-between; align-items: center;">
                <div>
                    <strong>{{ $a->judul }}</strong><br>
                    <small style="color: #666;">{{ $a->sector->nama_sector }} | {{ $a->tanggal_mulai->format('d/m/Y') }}</small>
                </div>
                <a href="{{ route('agenda.show', $a) }}" class="btn btn-sm btn-info" style="background: #17a2b8;">Detail</a>
            </div>
        @empty
            <p style="text-align: center; color: #666; padding: 20px 0;">Tidak ada agenda yang menunggu persetujuan.</p>
        @endforelse
    </div>
</div>
@endsection