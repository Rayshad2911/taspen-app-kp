@extends('layouts.app')

@section('content')
<div class="page-header">
    <div style="display: flex; justify-content: space-between; align-items: center;">
        <div>
            <h1>Data Tamu</h1>
            <p>Kelola data tamu mitra kerja Taspen KC Palembang</p>
        </div>
        @if(Auth::user()->role === 'admin' || Auth::user()->role === 'sector_head')
        <a href="{{ route('tamu.create') }}" class="btn btn-primary">+ Catat Tamu Baru</a>
        @endif
    </div>
</div>

<div class="form-card" style="max-width: 100%; margin-bottom: 20px; padding: 15px;">
    <form action="{{ route('tamu.index') }}" method="GET" style="display: flex; gap: 15px; align-items: flex-end;">
        <div class="form-group" style="margin-bottom: 0;">
            <label>Status</label>
            <select name="status" class="form-control">
                <option value="">Semua Status</option>
                <option value="menunggu" {{ request('status') == 'menunggu' ? 'selected' : '' }}>Menunggu</option>
                <option value="sedang_bertemu" {{ request('status') == 'sedang_bertemu' ? 'selected' : '' }}>Sedang Bertemu</option>
                <option value="selesai" {{ request('status') == 'selesai' ? 'selected' : '' }}>Selesai</option>
            </select>
        </div>
        
        @if(Auth::user()->role !== 'sector_head')
        <div class="form-group" style="margin-bottom: 0;">
            <label>Sektor Tujuan</label>
            <select name="sector_id" class="form-control">
                <option value="">Semua Sektor</option>
                @foreach($sectors as $sector)
                    <option value="{{ $sector->id }}" {{ request('sector_id') == $sector->id ? 'selected' : '' }}>{{ $sector->nama_sector }}</option>
                @endforeach
            </select>
        </div>
        @endif
        
        <div class="form-group" style="margin-bottom: 0;">
            <label>Tanggal</label>
            <input type="date" name="tanggal" class="form-control" value="{{ request('tanggal') }}">
        </div>
        
        <button type="submit" class="btn btn-primary">Filter</button>
        <a href="{{ route('tamu.index') }}" class="btn" style="background: #e2e8f0; color: #333;">Reset</a>
    </form>
</div>

<div class="table-responsive">
    <table>
        <thead>
            <tr>
                <th>No. Antrean</th>
                <th>Waktu Masuk</th>
                <th>Nama Tamu</th>
                <th>Instansi</th>
                <th>Sektor Tujuan</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($tamus as $tamu)
            <tr>
                <td>
                    @if($tamu->nomor_urut)
                        <span class="badge badge-queue">#{{ str_pad($tamu->nomor_urut, 3, '0', STR_PAD_LEFT) }}</span>
                    @else
                        -
                    @endif
                </td>
                <td>{{ $tamu->waktu_masuk->format('d/m/Y H:i') }}</td>
                <td>
                    <strong>{{ $tamu->nama_tamu }}</strong>
                    @if($tamu->jumlah_tamu > 1)
                        <div style="font-size: 11px; color: #666; margin-top: 2px;">
                            <i class="fas fa-users"></i> +{{ $tamu->jumlah_tamu - 1 }} orang lainnya
                        </div>
                    @endif
                </td>
                <td>{{ $tamu->instansi ?? '-' }}</td>
                <td>{{ $tamu->sector->nama_sector }}</td>
                <td>
                    <span class="badge {{ $tamu->statusClass() }}">
                        {{ $tamu->statusLabel() }}
                    </span>
                </td>
                <td>
                    <a href="{{ route('tamu.show', $tamu) }}" class="btn btn-sm btn-info" style="background: #17a2b8;">Detail</a>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="7" style="text-align: center;">Belum ada data tamu.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

<div style="margin-top: 20px;">
    {{ $tamus->links() }}
</div>
@endsection
