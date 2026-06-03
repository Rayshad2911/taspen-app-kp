@extends('layouts.app')

@section('content')
<div class="page-header">
    <div style="display: flex; justify-content: space-between; align-items: center;">
        <div>
            <h1>Kelola User</h1>
            <p>Manajemen pengguna aplikasi Taspen</p>
        </div>
        <a href="{{ route('user.create') }}" class="btn btn-primary">+ Tambah User</a>
    </div>
</div>

<div class="table-responsive">
    <table>
        <thead>
            <tr>
                <th>Nama Lengkap</th>
                <th>Email</th>
                <th>Role</th>
                <th>Sektor</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach($users as $user)
            <tr>
                <td>{{ $user->nama }}</td>
                <td>{{ $user->email }}</td>
                <td>
                    <span class="badge {{ $user->role == 'admin' ? 'badge-danger' : ($user->role == 'branch_manager' ? 'badge-success' : 'badge-info') }}">
                        {{ strtoupper(str_replace('_', ' ', $user->role)) }}
                    </span>
                </td>
                <td>{{ $user->sector ? $user->sector->nama_sector : '-' }}</td>
                <td>
                    <a href="{{ route('user.edit', $user) }}" class="btn btn-sm btn-primary">Edit</a>
                    @if(Auth::id() !== $user->id)
                    <form action="{{ route('user.destroy', $user) }}" method="POST" style="display: inline;" onsubmit="return confirm('Hapus user ini?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-sm btn-danger">Hapus</button>
                    </form>
                    @endif
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>

<div style="margin-top: 20px;">
    {{ $users->links() }}
</div>
@endsection
