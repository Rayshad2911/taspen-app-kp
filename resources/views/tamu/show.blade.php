@extends('layouts.app')

@section('content')
<div class="page-header">
    <div style="display: flex; justify-content: space-between; align-items: center;">
        <div>
            <h1>Detail Tamu</h1>
            <p>Informasi kunjungan: {{ $tamu->nama_tamu }}</p>
        </div>
        <a href="{{ route('tamu.index') }}" class="btn" style="background: #e2e8f0; color: #333;">&larr; Kembali</a>
    </div>
</div>

<div style="display: grid; grid-template-columns: 2fr 1fr; gap: 20px;">
    <div class="form-card" style="margin-top: 0;">
        <h3 style="margin-bottom: 20px; color: #0a3d62;">Informasi Kunjungan</h3>
        
        <table style="box-shadow: none; margin-top: 0;">
            @if($tamu->nomor_urut)
            <tr>
                <th style="width: 30%;">No. Antrean</th>
                <td><span class="badge badge-queue" style="font-size: 14px;">#{{ str_pad($tamu->nomor_urut, 3, '0', STR_PAD_LEFT) }}</span></td>
            </tr>
            @endif
            <tr>
                <th style="width: 30%;">Status Kunjungan</th>
                <td><span class="badge {{ $tamu->statusClass() }}">{{ $tamu->statusLabel() }}</span></td>
            </tr>
            <tr>
                <th>Waktu Masuk</th>
                <td>{{ $tamu->waktu_masuk->format('d F Y, H:i') }}</td>
            </tr>
            <tr>
                <th>Waktu Keluar</th>
                <td>{{ $tamu->waktu_keluar ? $tamu->waktu_keluar->format('d F Y, H:i') : '-' }}</td>
            </tr>
            <tr>
                <th>Nama Tamu</th>
                <td>
                    {{ $tamu->nama_tamu }}
                    @if($tamu->jumlah_tamu > 1)
                        <span style="color: #666; font-weight: normal; margin-left: 5px;">(Rombongan: {{ $tamu->jumlah_tamu }} orang)</span>
                    @endif
                </td>
            </tr>
            <tr>
                <th>Instansi</th>
                <td>{{ $tamu->instansi ?? '-' }}</td>
            </tr>
            <tr>
                <th>Jabatan</th>
                <td>{{ $tamu->jabatan ?? '-' }}</td>
            </tr>
            <tr>
                <th>No. Kontak</th>
                <td>{{ $tamu->no_hp ?? '-' }}</td>
            </tr>
            <tr>
                <th>Alamat</th>
                <td>{{ $tamu->alamat ? nl2br(e($tamu->alamat)) : '-' }}</td>
            </tr>
            <tr>
                <th>Sektor Tujuan</th>
                <td>{{ $tamu->sector->nama_sector }}</td>
            </tr>
            <tr>
                <th>Keperluan</th>
                <td>{{ nl2br(e($tamu->keperluan)) }}</td>
            </tr>
            <tr>
                <th>Dicatat Oleh</th>
                <td>{{ $tamu->user->nama }}</td>
            </tr>
            @if($tamu->foto)
            <tr>
                <th>Foto Tamu</th>
                <td>
                    <img src="{{ asset($tamu->foto) }}" alt="Foto Tamu" style="max-width: 200px; border-radius: 5px; box-shadow: 0 1px 3px rgba(0,0,0,0.2);">
                </td>
            </tr>
            @endif
        </table>

        @if(Auth::user()->role === 'admin' || Auth::user()->role === 'sector_head')
        <div style="margin-top: 20px; display: flex; gap: 10px;">
            <a href="{{ route('tamu.edit', $tamu) }}" class="btn btn-primary">Edit Data</a>
            
            <form action="{{ route('tamu.destroy', $tamu) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus data tamu ini?');">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-danger">Hapus</button>
            </form>
        </div>
        @endif
    </div>

    <div style="display: flex; flex-direction: column; gap: 20px;">
        @if(Auth::user()->role === 'admin' || Auth::user()->role === 'sector_head')
        <div class="form-card" style="margin-top: 0;">
            <h3 style="margin-bottom: 15px; color: #0a3d62;">Update Status</h3>
            <form action="{{ route('tamu.status', $tamu) }}" method="POST">
                @csrf
                @method('PATCH')
                <div class="form-group">
                    <select name="status" class="form-control" onchange="this.form.submit()">
                        <option value="menunggu" {{ $tamu->status == 'menunggu' ? 'selected' : '' }}>Menunggu</option>
                        <option value="sedang_bertemu" {{ $tamu->status == 'sedang_bertemu' ? 'selected' : '' }}>Sedang Bertemu</option>
                        <option value="selesai" {{ $tamu->status == 'selesai' ? 'selected' : '' }}>Selesai</option>
                    </select>
                </div>
            </form>
        </div>
        @endif

        @if(Auth::user()->role === 'admin')
        <div class="form-card" style="margin-top: 0; background: #e3f2fd; border-left: 4px solid #3498db;">
            <h3 style="margin-bottom: 10px; color: #0a3d62;">Tindak Lanjut Agenda</h3>
            <p style="font-size: 13px; color: #555; margin-bottom: 15px;">Buat pengajuan agenda ke Branch Manager berdasarkan kunjungan tamu ini.</p>
            <a href="{{ route('agenda.create', ['tamu_id' => $tamu->id]) }}" class="btn btn-primary" style="width: 100%; text-align: center;">Buat Agenda Baru</a>
        </div>
        @endif

        @if($tamu->agenda->count() > 0)
        <div class="form-card" style="margin-top: 0;">
            <h3 style="margin-bottom: 15px; color: #0a3d62;">Agenda Terkait</h3>
            @foreach($tamu->agenda as $ag)
                <div style="padding: 10px; background: #f8f9fa; border-radius: 5px; margin-bottom: 10px; border-left: 3px solid {{ $ag->status_approval == 'disetujui' ? '#2ecc71' : ($ag->status_approval == 'ditolak' ? '#e74c3c' : '#f39c12') }}">
                    <a href="{{ route('agenda.show', $ag) }}" style="font-weight: 600; color: #333; text-decoration: none; display: block; margin-bottom: 5px;">{{ $ag->judul }}</a>
                    <span style="font-size: 12px; color: #666;">Status: {{ strtoupper($ag->status_approval) }}</span>
                </div>
            @endforeach
        </div>
        @endif

        <div class="form-card" style="margin-top: 0;">
            <h3 style="margin-bottom: 15px; color: #0a3d62;">Berkas & Arsip Tamu</h3>
            
            @if($tamu->dokumens->count() > 0)
                <ul style="list-style: none; padding: 0; margin-bottom: 20px;">
                @foreach($tamu->dokumens as $dok)
                    <li style="padding: 10px; background: #f8f9fa; border: 1px solid #ddd; margin-bottom: 5px; border-radius: 5px; display: flex; justify-content: space-between; align-items: center;">
                        <div>
                            <a href="{{ asset($dok->file_path) }}" target="_blank" style="font-weight: 600; text-decoration: none; color: #0a3d62;">{{ $dok->judul_dokumen }}</a>
                            @if($dok->nomor_surat) <br><small style="color: #e67e22; font-weight: 600;">No: {{ $dok->nomor_surat }}</small> @endif
                            <br><small style="color: #666;">{{ ucfirst(str_replace('_', ' ', $dok->jenis_dokumen)) }} - Oleh: {{ $dok->user->nama }}</small>
                        </div>
                        @if(Auth::user()->role === 'admin')
                        <form action="{{ route('dokumen.destroy', $dok) }}" method="POST" onsubmit="return confirm('Hapus dokumen ini?');">
                            @csrf @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-danger" style="padding: 2px 8px; font-size: 11px;">Hapus</button>
                        </form>
                        @endif
                    </li>
                @endforeach
                </ul>
            @else
                <p style="font-size: 13px; color: #666; margin-bottom: 15px;">Belum ada arsip terlampir.</p>
            @endif
            
            @if(Auth::user()->role === 'admin')
            <hr style="margin: 15px 0; border: 0; border-top: 1px solid #eee;">
            
            <form action="{{ route('dokumen.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <input type="hidden" name="tamu_id" value="{{ $tamu->id }}">
                
                <div class="form-group">
                    <label>Jenis Dokumen</label>
                    <select name="jenis_dokumen" class="form-control" required>
                        <option value="surat_masuk">Surat Masuk</option>
                        <option value="proposal">Proposal</option>
                        <option value="foto_kegiatan">Foto Dokumentasi</option>
                        <option value="arsip_lainnya">Arsip Lainnya</option>
                    </select>
                </div>

                <div class="form-group">
                    <label>Nomor Surat (Opsional)</label>
                    <input type="text" name="nomor_surat" class="form-control" placeholder="Contoh: 01/EXT/TASPEN/2026">
                </div>
                
                <div class="form-group">
                    <label>Judul / Nama File</label>
                    <input type="text" name="judul_dokumen" class="form-control" required placeholder="Contoh: Proposal Kerjasama">
                </div>
                
                <div class="form-group">
                    <label>Upload File</label>
                    <input type="file" name="file_dokumen" class="form-control" required accept=".pdf,.doc,.docx,.jpg,.jpeg,.png">
                </div>
                
                <button type="submit" class="btn btn-primary" style="width: 100%;">Upload Dokumen</button>
            </form>
            @endif
        </div>
    </div>
</div>
@endsection
