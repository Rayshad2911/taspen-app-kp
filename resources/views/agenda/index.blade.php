@extends('layouts.app')

@section('content')
<div class="page-header">
    <div style="display: flex; justify-content: space-between; align-items: center;">
        <div>
            <h1>Data Agenda Kegiatan</h1>
            <p>Jadwal dan pengajuan kegiatan per sektor</p>
        </div>
        @if(Auth::user()->role === 'admin')
        <a href="{{ route('agenda.create') }}" class="btn btn-primary">+ Buat Agenda Baru</a>
        @endif
    </div>
</div>

<div class="form-card" style="max-width: 100%; margin-bottom: 20px; padding: 15px;">
    <form action="{{ route('agenda.index') }}" method="GET" style="display: flex; gap: 15px; align-items: flex-end;">
        <div class="form-group" style="margin-bottom: 0;">
            <label>Status</label>
            <select name="status" class="form-control">
                <option value="">Semua Status</option>
                <option value="menunggu" {{ request('status') == 'menunggu' ? 'selected' : '' }}>Menunggu</option>
                <option value="disetujui" {{ request('status') == 'disetujui' ? 'selected' : '' }}>Disetujui</option>
                <option value="ditolak" {{ request('status') == 'ditolak' ? 'selected' : '' }}>Ditolak</option>
            </select>
        </div>
        
        @if(Auth::user()->role !== 'sector_head')
        <div class="form-group" style="margin-bottom: 0;">
            <label>Sektor</label>
            <select name="sector_id" class="form-control">
                <option value="">Semua Sektor</option>
                @foreach($sectors as $sector)
                    <option value="{{ $sector->id }}" {{ request('sector_id') == $sector->id ? 'selected' : '' }}>{{ $sector->nama_sector }}</option>
                @endforeach
            </select>
        </div>
        @endif
        
        <div class="form-group" style="margin-bottom: 0;">
            <label>Bulan</label>
            <select name="bulan" class="form-control">
                <option value="">Semua Bulan</option>
                @for($i=1; $i<=12; $i++)
                    <option value="{{ str_pad($i, 2, '0', STR_PAD_LEFT) }}" {{ request('bulan') == str_pad($i, 2, '0', STR_PAD_LEFT) ? 'selected' : '' }}>
                        {{ date('F', mktime(0, 0, 0, $i, 1)) }}
                    </option>
                @endfor
            </select>
        </div>
        
        <div class="form-group" style="margin-bottom: 0;">
            <label>Tahun</label>
            <select name="tahun" class="form-control">
                <option value="">Semua Tahun</option>
                @for($i=date('Y')-2; $i<=date('Y')+2; $i++)
                    <option value="{{ $i }}" {{ request('tahun') == $i ? 'selected' : '' }}>{{ $i }}</option>
                @endfor
            </select>
        </div>
        
        <button type="submit" class="btn btn-primary">Filter</button>
        <a href="{{ route('agenda.index') }}" class="btn" style="background: #e2e8f0; color: #333;">Reset</a>
    </form>
</div>

<div class="table-responsive">
    <table>
        <thead>
            <tr>
                <th>Waktu Kegiatan</th>
                <th>Judul Agenda</th>
                <th>Sektor</th>
                <th>Terkait Tamu</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($agendas as $agenda)
            <tr>
                <td>
                    {{ $agenda->tanggal_mulai->format('d/m/Y H:i') }}
                    @if($agenda->tanggal_selesai)
                        <br><small style="color: #666;">s/d {{ $agenda->tanggal_selesai->format('d/m/Y H:i') }}</small>
                    @endif
                </td>
                <td>
                    <strong>{{ $agenda->judul }}</strong>
                    <br><small style="color: #666;">{{ ucfirst($agenda->jenis_agenda) }}</small>
                </td>
                <td>{{ $agenda->sector->nama_sector }}</td>
                <td>
                    @if($agenda->tamu)
                        <a href="{{ route('tamu.show', $agenda->tamu) }}" style="text-decoration: none; color: #3498db;">{{ $agenda->tamu->nama_tamu }}</a>
                    @else
                        -
                    @endif
                </td>
                <td>
                    @if($agenda->status_approval === 'menunggu')
                        <span class="badge badge-warning">Menunggu</span>
                    @elseif($agenda->status_approval === 'disetujui')
                        <span class="badge badge-success">Disetujui</span>
                    @else
                        <span class="badge badge-danger">Ditolak</span>
                    @endif
                </td>
                <td>
                    <a href="{{ route('agenda.show', $agenda) }}" class="btn btn-sm btn-info" style="background: #17a2b8;">Detail</a>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="6" style="text-align: center;">Belum ada agenda kegiatan.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

<div style="margin-top: 20px;">
    {{ $agendas->links() }}
</div>
@endsection
