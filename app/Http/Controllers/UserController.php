<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Sector;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    public function index(Request $request)
    {
        $query = User::with('sector');
        if ($request->filled('role')) {
            $query->where('role', $request->role);
        }
        $users = $query->latest()->paginate(15)->withQueryString();
        return view('user.index', compact('users'));
    }

    public function create()
    {
        $sectors = Sector::all();
        return view('user.create', compact('sectors'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama'      => 'required|string|max:255',
            'email'     => 'required|email|unique:users,email',
            'password'  => 'required|string|min:6|confirmed',
            'role'      => 'required|in:admin,sector_head,branch_manager',
            'sector_id' => 'nullable|exists:sectors,id',
        ]);

        User::create([
            'nama'      => $validated['nama'],
            'email'     => $validated['email'],
            'password'  => Hash::make($validated['password']),
            'role'      => $validated['role'],
            'sector_id' => $validated['role'] === 'sector_head' ? $validated['sector_id'] : null,
        ]);

        return redirect()->route('user.index')
            ->with('success', 'User berhasil ditambahkan.');
    }

    public function edit(User $user)
    {
        $sectors = Sector::all();
        return view('user.edit', compact('user', 'sectors'));
    }

    public function update(Request $request, User $user)
    {
        $validated = $request->validate([
            'nama'      => 'required|string|max:255',
            'email'     => 'required|email|unique:users,email,' . $user->id,
            'password'  => 'nullable|string|min:6|confirmed',
            'role'      => 'required|in:admin,sector_head,branch_manager',
            'sector_id' => 'nullable|exists:sectors,id',
        ]);

        $data = [
            'nama'      => $validated['nama'],
            'email'     => $validated['email'],
            'role'      => $validated['role'],
            'sector_id' => $validated['role'] === 'sector_head' ? $validated['sector_id'] : null,
        ];

        if (!empty($validated['password'])) {
            $data['password'] = Hash::make($validated['password']);
        }

        $user->update($data);

        return redirect()->route('user.index')
            ->with('success', 'User berhasil diperbarui.');
    }

    public function destroy(User $user)
    {
        if ($user->id === auth()->id()) {
            return redirect()->route('user.index')
                ->with('error', 'Tidak dapat menghapus akun Anda sendiri.');
        }
        $user->delete();
        return redirect()->route('user.index')
            ->with('success', 'User berhasil dihapus.');
    }
}
