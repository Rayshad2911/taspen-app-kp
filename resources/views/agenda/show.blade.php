@extends('layouts.app')

@section('content')
<div class="page-header">
    <div style="display: flex; justify-content: space-between; align-items: center;">
        <div>
            <h1>Detail Agenda</h1>
            <p>{{ $agenda->judul }}</p>
        </div>
        <a href="{{ route('agenda.index') }}" class="btn" style="background: #e2e8f0; color: #333;">&larr; Kembali</a>
    </div>
</div>

<div style="display: grid; grid-template-columns: 2fr 1fr; gap: 20px;">
    <div class="form-card" style="margin-top: 0;">
        <div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 20px;">
            <h3 style="color: #0a3d62; margin: 0;">Informasi Kegiatan</h3>
            @if($agenda->status_approval === 'menunggu')
                <span class="badge badge-warning" style="font-size: 14px;">MENUNGGU APPROVAL</span>
            @elseif($agenda->status_approval === 'disetujui')
                <span class="badge badge-success" style="font-size: 14px;">DISETUJUI</span>
            @else
                <span class="badge badge-danger" style="font-size: 14px;">DITOLAK</span>
            @endif
        </div>
        
        <table style="box-shadow: none; margin-top: 0;">
            <tr>
                <th style="width: 30%;">Sektor Pelaksana</th>
                <td><strong>{{ $agenda->sector->nama_sector }}</strong></td>
            </tr>
            <tr>
                <th>Jenis Agenda</th>
                <td>{{ ucfirst($agenda->jenis_agenda) }}</td>
            </tr>
            <tr>
                <th>Waktu Pelaksanaan</th>
                <td>
                    {{ $agenda->tanggal_mulai->format('d F Y, H:i') }}
                    @if($agenda->tanggal_selesai)
                        <br>s/d {{ $agenda->tanggal_selesai->format('d F Y, H:i') }}
                    @endif
                </td>
            </tr>
            <tr>
                <th>Lokasi</th>
                <td>{{ $agenda->lokasi ?? '-' }}</td>
            </tr>
            <tr>
                <th>Deskripsi</th>
                <td>{{ nl2br(e($agenda->deskripsi)) ?: '-' }}</td>
            </tr>
            @if($agenda->tamu)
            <tr>
                <th>Terkait Tamu</th>
                <td>
                    <a href="{{ route('tamu.show', $agenda->tamu) }}" style="color: #3498db; font-weight: 600; text-decoration: none;">
                        {{ $agenda->tamu->nama_tamu }} ({{ $agenda->tamu->instansi ?? '-' }})
                    </a>
                </td>
            </tr>
            @endif
            <tr>
                <th>Diajukan Oleh</th>
                <td>{{ $agenda->user->nama }} <small style="color: #666;">({{ $agenda->created_at->format('d/m/Y H:i') }})</small></td>
            </tr>
        </table>

        @if(Auth::user()->role === 'admin' && $agenda->status_approval === 'menunggu')
        <div style="margin-top: 20px; display: flex; gap: 10px;">
            <a href="{{ route('agenda.edit', $agenda) }}" class="btn btn-primary">Edit Agenda</a>
            
            <form action="{{ route('agenda.destroy', $agenda) }}" method="POST" onsubmit="return confirm('Yakin ingin membatalkan/menghapus pengajuan ini?');">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-danger">Hapus Pengajuan</button>
            </form>
        </div>
        @endif
    </div>

    <div style="display: flex; flex-direction: column; gap: 20px;">
        <div class="form-card" style="margin-top: 0;">
            <h3 style="margin-bottom: 15px; color: #0a3d62;">Berkas & Surat Kegiatan</h3>
            
            @if($agenda->dokumens->count() > 0)
                <ul style="list-style: none; padding: 0; margin-bottom: 20px;">
                @foreach($agenda->dokumens as $dok)
                    <li style="padding: 10px; background: #f8f9fa; border: 1px solid #ddd; margin-bottom: 5px; border-radius: 5px;">
                        <div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 5px;">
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
                        </div>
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
                <input type="hidden" name="agenda_id" value="{{ $agenda->id }}">
                
                <div class="form-group">
                    <label>Jenis Dokumen</label>
                    <select name="jenis_dokumen" class="form-control" required>
                        <option value="proposal">Proposal</option>
                        <option value="surat_masuk">Surat Masuk</option>
                        <option value="surat_keluar">Surat Keluar</option>
                        <option value="foto_kegiatan">Foto Kegiatan</option>
                        <option value="arsip_lainnya">Arsip Lainnya</option>
                    </select>
                </div>
                
                <div class="form-group">
                    <label>Nomor Surat (Opsional)</label>
                    <input type="text" name="nomor_surat" class="form-control" placeholder="Contoh: 01/EXT/TASPEN/2026">
                </div>
                
                <div class="form-group">
                    <label>Judul / Nama File</label>
                    <input type="text" name="judul_dokumen" class="form-control" required placeholder="Contoh: Proposal Senam Rutin">
                </div>
                
                <div class="form-group">
                    <label>Upload File</label>
                    <input type="file" name="file_dokumen" class="form-control" required accept=".pdf,.doc,.docx,.jpg,.jpeg,.png">
                </div>
                
                <button type="submit" class="btn btn-primary" style="width: 100%;">Upload Dokumen</button>
            </form>
            @endif
        </div>

        @if(Auth::user()->role === 'branch_manager' && $agenda->status_approval === 'menunggu')
        <div class="form-card" style="margin-top: 0; background: #fff3cd; border-left: 4px solid #f39c12;">
            <h3 style="margin-bottom: 15px; color: #856404;">Tindakan Approval</h3>
            
            <form action="{{ route('agenda.approve', $agenda) }}" method="POST" style="margin-bottom: 15px;">
                @csrf
                @method('PATCH')
                <div class="form-group">
                    <label>Catatan Persetujuan (Opsional)</label>
                    <textarea name="catatan" class="form-control" rows="2"></textarea>
                </div>
                <button type="submit" class="btn btn-success" style="width: 100%;">Setujui Agenda</button>
            </form>

            <form action="{{ route('agenda.reject', $agenda) }}" method="POST" onsubmit="return confirm('Anda yakin menolak agenda ini?');">
                @csrf
                @method('PATCH')
                <div class="form-group" style="margin-top: 15px; border-top: 1px solid #ffeeba; padding-top: 15px;">
                    <label>Alasan Penolakan</label>
                    <textarea name="catatan" class="form-control" rows="2" required placeholder="Wajib diisi jika menolak"></textarea>
                </div>
                <button type="submit" class="btn btn-danger" style="width: 100%;">Tolak Agenda</button>
            </form>
        </div>
        @endif

        <div class="form-card" style="margin-top: 0;">
            <h3 style="margin-bottom: 15px; color: #0a3d62;">Riwayat Proses</h3>
            
            <div style="position: relative; padding-left: 20px; border-left: 2px solid #ddd; margin-left: 10px;">
                <!-- Pengajuan -->
                <div style="margin-bottom: 15px; position: relative;">
                    <div style="position: absolute; left: -26px; top: 0; width: 10px; height: 10px; border-radius: 50%; background: #3498db;"></div>
                    <strong style="display: block; font-size: 14px;">Agenda Diajukan</strong>
                    <span style="font-size: 12px; color: #666;">Oleh: {{ $agenda->user->nama }}</span><br>
                    <span style="font-size: 12px; color: #999;">{{ $agenda->created_at->format('d/m/Y H:i') }}</span>
                </div>

                <!-- Log Approval -->
                @foreach($agenda->approvalLogs as $log)
                <div style="margin-bottom: 15px; position: relative;">
                    <div style="position: absolute; left: -26px; top: 0; width: 10px; height: 10px; border-radius: 50%; background: {{ $log->aksi == 'disetujui' ? '#2ecc71' : '#e74c3c' }};"></div>
                    <strong style="display: block; font-size: 14px;">Agenda {{ ucfirst($log->aksi) }}</strong>
                    <span style="font-size: 12px; color: #666;">Oleh: {{ $log->user->nama }}</span><br>
                    <span style="font-size: 12px; color: #999;">{{ $log->created_at->format('d/m/Y H:i') }}</span>
                    @if($log->catatan)
                        <div style="margin-top: 5px; padding: 8px; background: #f8f9fa; font-size: 13px; border-radius: 4px;">
                            "{{ $log->catatan }}"
                        </div>
                    @endif
                </div>
                @endforeach
                
                @if($agenda->status_approval === 'menunggu')
                <div style="position: relative;">
                    <div style="position: absolute; left: -26px; top: 0; width: 10px; height: 10px; border-radius: 50%; background: #f39c12;"></div>
                    <strong style="display: block; font-size: 14px; color: #f39c12;">Menunggu Branch Manager</strong>
                </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
