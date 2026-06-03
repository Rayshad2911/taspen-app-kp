@extends('layouts.app')

@section('content')
<div class="page-header">
    <div style="display: flex; align-items: center; gap: 15px;">
        <div style="width: 60px; height: 60px; background: linear-gradient(135deg, #0a3d62, #3498db); border-radius: 50%; display: flex; align-items: center; justify-content: center; color: white; font-size: 24px; font-weight: bold; box-shadow: 0 4px 6px rgba(0,0,0,0.1);">
            {{ strtoupper(substr(Auth::user()->nama, 0, 1)) }}
        </div>
        <div>
            <h1 style="margin: 0; font-size: 24px;">Profil Pengguna</h1>
            <p style="margin: 5px 0 0 0; color: #666;">Kelola informasi profil dan keamanan akun Anda.</p>
        </div>
    </div>
</div>

<div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(400px, 1fr)); gap: 30px;">
    
    <!-- Kartu Edit Profil -->
    <div class="form-card" style="margin-top: 0; border-top: 4px solid #3498db; position: relative; overflow: hidden;">
        <!-- Dekorasi Background -->
        <div style="position: absolute; top: -50px; right: -50px; width: 100px; height: 100px; background: rgba(52, 152, 219, 0.1); border-radius: 50%;"></div>
        
        <h3 style="margin-bottom: 20px; color: #0a3d62; display: flex; align-items: center; gap: 10px;">
            <svg width="20" height="20" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
            Informasi Pribadi
        </h3>
        
        <form action="{{ route('profile.update') }}" method="POST">
            @csrf
            @method('PUT')
            
            <div class="form-group">
                <label>Nama Lengkap</label>
                <input type="text" name="nama" class="form-control" value="{{ old('nama', $user->nama) }}" required style="background: #f8fafc; border: 1px solid #e2e8f0;">
                @error('nama')
                    <span style="color: #e74c3c; font-size: 13px; display: block; margin-top: 5px;">{{ $message }}</span>
                @enderror
            </div>
            
            <div class="form-group">
                <label>Email</label>
                <input type="email" name="email" class="form-control" value="{{ old('email', $user->email) }}" required style="background: #f8fafc; border: 1px solid #e2e8f0;">
                @error('email')
                    <span style="color: #e74c3c; font-size: 13px; display: block; margin-top: 5px;">{{ $message }}</span>
                @enderror
            </div>
            
            <div class="form-group">
                <label>Role Sistem</label>
                <input type="text" class="form-control" value="{{ strtoupper(str_replace('_', ' ', $user->role)) }}" disabled style="background: #e9ecef; cursor: not-allowed; font-weight: 600; color: #666;">
                <small style="color: #888; display: block; margin-top: 5px;">Hubungi administrator jika ingin mengubah role/hak akses.</small>
            </div>
            
            @if($user->role === 'sector_head' && $user->sector)
            <div class="form-group">
                <label>Sektor / Divisi</label>
                <input type="text" class="form-control" value="{{ $user->sector->nama_sector }}" disabled style="background: #e9ecef; cursor: not-allowed; font-weight: 600; color: #666;">
            </div>
            @endif
            
            <button type="submit" class="btn btn-primary" style="width: 100%; margin-top: 10px; padding: 12px; font-weight: 600; letter-spacing: 0.5px;">Simpan Profil</button>
        </form>
    </div>

    <!-- Kartu Ubah Password -->
    <div class="form-card" style="margin-top: 0; border-top: 4px solid #e74c3c; position: relative; overflow: hidden;">
        <!-- Dekorasi Background -->
        <div style="position: absolute; top: -50px; right: -50px; width: 100px; height: 100px; background: rgba(231, 76, 60, 0.1); border-radius: 50%;"></div>

        <h3 style="margin-bottom: 20px; color: #c0392b; display: flex; align-items: center; gap: 10px;">
            <svg width="20" height="20" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path></svg>
            Ubah Password
        </h3>
        
        <form action="{{ route('profile.password') }}" method="POST">
            @csrf
            @method('PUT')
            
            <div class="form-group">
                <label>Password Saat Ini</label>
                <input type="password" name="current_password" class="form-control" required style="background: #f8fafc; border: 1px solid #e2e8f0;" placeholder="Masukkan password yang aktif">
                @error('current_password')
                    <span style="color: #e74c3c; font-size: 13px; display: block; margin-top: 5px;">{{ $message }}</span>
                @enderror
            </div>
            
            <div class="form-group">
                <label>Password Baru</label>
                <input type="password" name="password" class="form-control" required style="background: #f8fafc; border: 1px solid #e2e8f0;" placeholder="Minimal 8 karakter">
                @error('password')
                    <span style="color: #e74c3c; font-size: 13px; display: block; margin-top: 5px;">{{ $message }}</span>
                @enderror
            </div>
            
            <div class="form-group">
                <label>Konfirmasi Password Baru</label>
                <input type="password" name="password_confirmation" class="form-control" required style="background: #f8fafc; border: 1px solid #e2e8f0;" placeholder="Ulangi password baru">
            </div>
            
            <button type="submit" class="btn" style="width: 100%; margin-top: 10px; padding: 12px; font-weight: 600; letter-spacing: 0.5px; background-color: #e74c3c; color: white;">Ganti Password</button>
        </form>
    </div>

</div>
@endsection
