<?php

namespace App\Http\Controllers;

use App\Models\Tamu;
use App\Models\Sector;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TamuController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::user();
        $query = Tamu::with(['sector', 'user'])->latest();

        // Sector head hanya lihat tamu sektornya
        if ($user->role === 'sector_head') {
            $query->where('sector_id', $user->sector_id);
        }

        // Filter status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Filter sektor (admin & manager)
        if ($request->filled('sector_id') && $user->role !== 'sector_head') {
            $query->where('sector_id', $request->sector_id);
        }

        // Filter tanggal
        if ($request->filled('tanggal')) {
            $query->whereDate('waktu_masuk', $request->tanggal);
        }

        $tamus = $query->paginate(15)->withQueryString();
        $sectors = Sector::all();

        return view('tamu.index', compact('tamus', 'sectors'));
    }

    public function create(Request $request)
    {
        $user = Auth::user();
        $sectors = $user->role === 'sector_head'
            ? Sector::where('id', $user->sector_id)->get()
            : Sector::all();

        $selectedSector = $request->get('sector_id', $user->sector_id);
        return view('tamu.create', compact('sectors', 'selectedSector'));
    }

    public function store(Request $request)
    {
        $user = Auth::user();

        $validated = $request->validate([
            'nama_tamu'   => 'required|string|max:255',
            'instansi'    => 'nullable|string|max:255',
            'jabatan'     => 'nullable|string|max:255',
            'alamat'      => 'nullable|string',
            'no_hp'       => 'nullable|string|max:20',
            'keperluan'   => 'required|string',
            'sector_id'   => 'required|exists:sectors,id',
            'waktu_masuk' => 'required|date',
            'foto'        => 'nullable|image|max:2048',
            'jumlah_tamu' => 'required|integer|min:1',
        ]);

        // Sector head hanya bisa input untuk sektornya
        if ($user->role === 'sector_head') {
            $validated['sector_id'] = $user->sector_id;
        }

        if ($request->hasFile('foto')) {
            $path = $request->file('foto')->store('public/tamu_fotos');
            $validated['foto'] = str_replace('public/', 'storage/', $path);
        }

        // Generate nomor urut for today
        $today = now()->format('Y-m-d');
        $lastTamu = Tamu::whereDate('waktu_masuk', $today)->orderByDesc('nomor_urut')->first();
        $nomorUrut = $lastTamu && $lastTamu->nomor_urut ? $lastTamu->nomor_urut + 1 : 1;

        Tamu::create(array_merge($validated, [
            'user_id'    => $user->id,
            'status'     => 'menunggu',
            'nomor_urut' => $nomorUrut,
        ]));

        return redirect()->route('tamu.index')
            ->with('success', 'Data tamu berhasil dicatat.');
    }

    public function show(Tamu $tamu)
    {
        $user = Auth::user();
        if ($user->role === 'sector_head' && $tamu->sector_id !== $user->sector_id) {
            abort(403);
        }
        $tamu->load(['sector', 'user', 'agenda.approvalLogs']);
        return view('tamu.show', compact('tamu'));
    }

    public function edit(Tamu $tamu)
    {
        $user = Auth::user();
        if ($user->role === 'sector_head' && $tamu->sector_id !== $user->sector_id) {
            abort(403);
        }
        $sectors = $user->role === 'sector_head'
            ? Sector::where('id', $user->sector_id)->get()
            : Sector::all();

        return view('tamu.edit', compact('tamu', 'sectors'));
    }

    public function update(Request $request, Tamu $tamu)
    {
        $user = Auth::user();
        if ($user->role === 'sector_head' && $tamu->sector_id !== $user->sector_id) {
            abort(403);
        }

        $validated = $request->validate([
            'nama_tamu'    => 'required|string|max:255',
            'instansi'     => 'nullable|string|max:255',
            'jabatan'      => 'nullable|string|max:255',
            'alamat'       => 'nullable|string',
            'no_hp'        => 'nullable|string|max:20',
            'keperluan'    => 'required|string',
            'sector_id'    => 'required|exists:sectors,id',
            'waktu_masuk'  => 'required|date',
            'waktu_keluar' => 'nullable|date|after_or_equal:waktu_masuk',
            'status'       => 'required|in:menunggu,sedang_bertemu,selesai',
            'foto'         => 'nullable|image|max:2048',
            'jumlah_tamu'  => 'required|integer|min:1',
        ]);

        if ($user->role === 'sector_head') {
            $validated['sector_id'] = $user->sector_id;
        }

        if ($request->hasFile('foto')) {
            $path = $request->file('foto')->store('public/tamu_fotos');
            $validated['foto'] = str_replace('public/', 'storage/', $path);
        }

        $tamu->update($validated);

        return redirect()->route('tamu.show', $tamu)
            ->with('success', 'Data tamu berhasil diperbarui.');
    }

    public function updateStatus(Request $request, Tamu $tamu)
    {
        $request->validate([
            'status' => 'required|in:menunggu,sedang_bertemu,selesai',
        ]);

        $data = ['status' => $request->status];
        if ($request->status === 'selesai' && !$tamu->waktu_keluar) {
            $data['waktu_keluar'] = now();
        }

        $tamu->update($data);

        return redirect()->back()->with('success', 'Status tamu diperbarui.');
    }

    public function destroy(Tamu $tamu)
    {
        $tamu->delete();
        return redirect()->route('tamu.index')
            ->with('success', 'Data tamu berhasil dihapus.');
    }
}
