@extends('layouts.app')

@section('content')
<div class="page-header">
    <h1>Tambah User Baru</h1>
</div>

<div class="form-card">
    <form action="{{ route('user.store') }}" method="POST">
        @csrf
        
        <div class="form-group">
            <label>Nama Lengkap *</label>
            <input type="text" name="nama" class="form-control" value="{{ old('nama') }}" required>
        </div>

        <div class="form-group">
            <label>Email *</label>
            <input type="email" name="email" class="form-control" value="{{ old('email') }}" required>
        </div>

        <div style="display: flex; gap: 20px;">
            <div class="form-group" style="flex: 1;">
                <label>Password *</label>
                <input type="password" name="password" class="form-control" required>
            </div>
            <div class="form-group" style="flex: 1;">
                <label>Konfirmasi Password *</label>
                <input type="password" name="password_confirmation" class="form-control" required>
            </div>
        </div>

        <div class="form-group">
            <label>Role *</label>
            <select name="role" id="role-select" class="form-control" required onchange="toggleSector()">
                <option value="admin" {{ old('role') == 'admin' ? 'selected' : '' }}>Admin / Operator</option>
                <option value="sector_head" {{ old('role') == 'sector_head' ? 'selected' : '' }}>Sector Head</option>
                <option value="branch_manager" {{ old('role') == 'branch_manager' ? 'selected' : '' }}>Branch Manager</option>
            </select>
        </div>

        <div class="form-group" id="sector-group" style="display: {{ old('role') == 'sector_head' ? 'block' : 'none' }};">
            <label>Penempatan Sektor *</label>
            <select name="sector_id" id="sector-select" class="form-control">
                <option value="">-- Pilih Sektor --</option>
                @foreach($sectors as $sector)
                    <option value="{{ $sector->id }}" {{ old('sector_id') == $sector->id ? 'selected' : '' }}>
                        {{ $sector->nama_sector }}
                    </option>
                @endforeach
            </select>
        </div>

        <div style="margin-top: 30px; display: flex; gap: 10px;">
            <button type="submit" class="btn btn-primary">Simpan User</button>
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
