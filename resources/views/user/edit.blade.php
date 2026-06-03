@extends('layouts.app')

@section('content')
<div class="page-header">
    <h1>Edit User</h1>
</div>

<div class="form-card">
    <form action="{{ route('user.update', $user) }}" method="POST">
        @csrf
        @method('PUT')
        
        <div class="form-group">
            <label>Nama Lengkap *</label>
            <input type="text" name="nama" class="form-control" value="{{ old('nama', $user->nama) }}" required>
        </div>

        <div class="form-group">
            <label>Email *</label>
            <input type="email" name="email" class="form-control" value="{{ old('email', $user->email) }}" required>
        </div>

        <div class="alert alert-info">
            <small>Kosongkan password jika tidak ingin mengubah password.</small>
        </div>

        <div style="display: flex; gap: 20px;">
            <div class="form-group" style="flex: 1;">
                <label>Password Baru</label>
                <input type="password" name="password" class="form-control">
            </div>
            <div class="form-group" style="flex: 1;">
                <label>Konfirmasi Password Baru</label>
                <input type="password" name="password_confirmation" class="form-control">
            </div>
        </div>

        <div class="form-group">
            <label>Role *</label>
            <select name="role" id="role-select" class="form-control" required onchange="toggleSector()">
                <option value="admin" {{ old('role', $user->role) == 'admin' ? 'selected' : '' }}>Admin / Operator</option>
                <option value="sector_head" {{ old('role', $user->role) == 'sector_head' ? 'selected' : '' }}>Sector Head</option>
                <option value="branch_manager" {{ old('role', $user->role) == 'branch_manager' ? 'selected' : '' }}>Branch Manager</option>
            </select>
        </div>

        <div class="form-group" id="sector-group" style="display: {{ old('role', $user->role) == 'sector_head' ? 'block' : 'none' }};">
            <label>Penempatan Sektor *</label>
            <select name="sector_id" id="sector-select" class="form-control">
                <option value="">-- Pilih Sektor --</option>
                @foreach($sectors as $sector)
                    <option value="{{ $sector->id }}" {{ old('sector_id', $user->sector_id) == $sector->id ? 'selected' : '' }}>
                        {{ $sector->nama_sector }}
                    </option>
                @endforeach
            </select>
        </div>

        <div style="margin-top: 30px; display: flex; gap: 10px;">
            <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
            <a href="{{ route('user.index') }}" class="btn" style="background: #e2e8f0; color: #333;">Batal</a>
        </div>
    </form>
</div>

<script>
function toggleSector() {
    var role = document.getElementById('role-select').value;
    var sectorGroup = document.getElementById('sector-group');
    var sectorSelect = document.getElementById('sector-select');
    
    if (role === 'sector_head') {
        sectorGroup.style.display = 'block';
        sectorSelect.setAttribute('required', 'required');
    } else {
        sectorGroup.style.display = 'none';
        sectorSelect.removeAttribute('required');
        sectorSelect.value = '';
    }
}
</script>
@endsection
