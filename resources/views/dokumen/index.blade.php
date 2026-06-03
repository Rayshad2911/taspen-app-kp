@extends('layouts.app')

@section('content')
<div class="page-header">
    <h1>Arsip & Surat Kegiatan</h1>
    <p>Pusat pengelolaan semua dokumen, berkas, surat masuk/keluar, dan dokumentasi foto.</p>
</div>

<div class="form-card" style="max-width: 100%; margin-bottom: 20px; padding: 15px;">
    <form action="{{ route('dokumen.index') }}" method="GET" style="display: flex; gap: 15px; align-items: flex-end;">
        
        <div class="form-group" style="margin-bottom: 0;">
            <label>Jenis Dokumen</label>
            <select name="jenis" class="form-control">
                <option value="">Semua Jenis</option>
                <option value="surat_masuk" {{ request('jenis') == 'surat_masuk' ? 'selected' : '' }}>Surat Masuk</option>
                <option value="surat_keluar" {{ request('jenis') == 'surat_keluar' ? 'selected' : '' }}>Surat Keluar</option>
                <option value="proposal" {{ request('jenis') == 'proposal' ? 'selected' : '' }}>Proposal</option>
                <option value="foto_kegiatan" {{ request('jenis') == 'foto_kegiatan' ? 'selected' : '' }}>Foto Kegiatan / Dokumentasi</option>
                <option value="arsip_lainnya" {{ request('jenis') == 'arsip_lainnya' ? 'selected' : '' }}>Arsip Lainnya</option>
            </select>
        </div>

        <div class="form-group" style="margin-bottom: 0; flex: 1;">
            <label>Cari Judul / No. Surat</label>
            <input type="text" name="search" class="form-control" value="{{ request('search') }}" placeholder="Ketik kata kunci...">
        </div>
        
        <button type="submit" class="btn btn-primary">Filter & Cari</button>
        <a href="{{ route('dokumen.index') }}" class="btn" style="background: #e2e8f0; color: #333;">Reset</a>
    </form>
</div>

<div class="table-responsive">
    <table>
        <thead>
            <tr>
                <th>Tanggal Upload</th>
                <th>Jenis Arsip</th>
                <th>No. Surat</th>
                <th>Judul File</th>
                <th>Terkait Agenda/Tamu</th>
                <th>Pengunggah</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($dokumens as $dok)
            <tr>
                <td>{{ $dok->created_at->format('d/m/Y H:i') }}</td>
                <td>
                    <span class="badge" style="background: #34495e;">
                        {{ strtoupper(str_replace('_', ' ', $dok->jenis_dokumen)) }}
                    </span>
                </td>
                <td>{{ $dok->nomor_surat ?? '-' }}</td>
                <td><strong>{{ $dok->judul_dokumen }}</strong></td>
                <td>
                    @if($dok->agenda_id)
                        <a href="{{ route('agenda.show', $dok->agenda_id) }}" style="color: #3498db; text-decoration: none;">Lihat Agenda</a>
                    @elseif($dok->tamu_id)
                        <a href="{{ route('tamu.show', $dok->tamu_id) }}" style="color: #3498db; text-decoration: none;">Lihat Tamu</a>
                    @else
                        -
                    @endif
                </td>
                <td>{{ $dok->user->nama }}</td>
                <td>
                    <a href="{{ asset($dok->file_path) }}" target="_blank" class="btn btn-sm btn-success">Download</a>
                    @if(Auth::id() === $dok->user_id || Auth::user()->role === 'admin')
                        <form action="{{ route('dokumen.destroy', $dok) }}" method="POST" style="display: inline;" onsubmit="return confirm('Hapus dokumen ini secara permanen?');">
                            @csrf @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-danger">Hapus</button>
                        </form>
                    @endif
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="7" style="text-align: center;">Belum ada arsip yang diunggah. Arsip bisa diupload dari menu Detail Tamu atau Detail Agenda.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

<div style="margin-top: 20px;">
    {{ $dokumens->links() }}
</div>
@endsection
