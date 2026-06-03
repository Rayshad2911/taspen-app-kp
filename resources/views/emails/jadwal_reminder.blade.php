<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Pengingat Jadwal</title>
    <style>
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background-color: #f4f7f9; margin: 0; padding: 20px; color: #333; }
        .container { max-width: 600px; margin: 0 auto; background: #ffffff; border-radius: 12px; overflow: hidden; box-shadow: 0 4px 15px rgba(0,0,0,0.05); }
        .header { background: linear-gradient(135deg, #0a3d62 0%, #072a45 100%); color: #ffffff; padding: 30px 20px; text-align: center; border-bottom: 5px solid #d4af37; }
        .header h1 { margin: 0; font-size: 24px; letter-spacing: 2px; }
        .content { padding: 30px; }
        .content p { font-size: 15px; line-height: 1.6; color: #555; }
        .schedule-card { background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 8px; padding: 20px; margin: 20px 0; border-left: 4px solid #d4af37; }
        .schedule-item { margin-bottom: 10px; }
        .schedule-item strong { color: #0a3d62; display: inline-block; width: 120px; }
        .btn { display: inline-block; background: #d4af37; color: #ffffff; text-decoration: none; padding: 12px 25px; border-radius: 6px; font-weight: bold; margin-top: 20px; text-align: center; }
        .footer { background: #f0f4f8; padding: 20px; text-align: center; font-size: 13px; color: #888; border-top: 1px solid #eee; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>TASPEN KC PALEMBANG</h1>
            <p style="margin: 5px 0 0; color: #e6f0fa; font-size: 14px;">Sistem Pengingat Jadwal Branch Manager</p>
        </div>
        <div class="content">
            <p>Halo, <strong>{{ $bm->nama }}</strong>,</p>
            <p>Ini adalah pengingat otomatis dari sistem bahwa Anda memiliki jadwal kegiatan sebagai berikut:</p>
            
            <div class="schedule-card">
                <h2 style="margin-top: 0; color: #0a3d62;">{{ $jadwal->judul }}</h2>
                <div class="schedule-item"><strong>Waktu Mulai:</strong> {{ $jadwal->waktu_mulai->format('d F Y, H:i') }}</div>
                @if($jadwal->waktu_selesai)
                    <div class="schedule-item"><strong>Waktu Selesai:</strong> {{ $jadwal->waktu_selesai->format('d F Y, H:i') }}</div>
                @endif
                <div class="schedule-item"><strong>Lokasi:</strong> {{ $jadwal->lokasi ?? 'Tidak ditentukan' }}</div>
                @if($jadwal->deskripsi)
                    <div class="schedule-item"><strong>Keterangan:</strong><br>{{ $jadwal->deskripsi }}</div>
                @endif
            </div>

            <p>Mohon untuk mempersiapkan diri sesuai dengan jadwal yang tertera. Anda dapat melihat detail jadwal secara langsung di dalam aplikasi Taspen.</p>

            <div style="text-align: center;">
                <a href="{{ url('/') }}" class="btn">Buka Aplikasi Taspen</a>
            </div>
        </div>
        <div class="footer">
            &copy; {{ date('Y') }} Taspen KC Palembang. Email ini dihasilkan secara otomatis oleh Sistem.
        </div>
    </div>
</body>
</html>
