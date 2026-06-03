<?php

namespace App\Http\Controllers;

use App\Models\JadwalManager;
use App\Models\User;
use App\Mail\JadwalReminderMail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;

class JadwalManagerController extends Controller
{
    public function index()
    {
        if (Auth::user()->role === 'branch_manager') {
            $jadwals = JadwalManager::orderBy('waktu_mulai', 'asc')->get();
            return view('jadwal.manager', compact('jadwals'));
        }

        // For admin
        $jadwals = JadwalManager::with('creator')->orderBy('waktu_mulai', 'desc')->paginate(10);
        return view('jadwal.index', compact('jadwals'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'judul' => 'required|string|max:255',
            'deskripsi' => 'nullable|string',
            'waktu_mulai' => 'required|date',
            'waktu_selesai' => 'nullable|date|after_or_equal:waktu_mulai',
            'lokasi' => 'nullable|string|max:255',
        ]);

        $validated['created_by'] = Auth::id();
        $validated['status'] = 'akan_datang';

        JadwalManager::create($validated);

        return redirect()->route('jadwal.index')->with('success', 'Jadwal Branch Manager berhasil ditambahkan.');
    }

    public function update(Request $request, JadwalManager $jadwal)
    {
        $validated = $request->validate([
            'status' => 'required|in:akan_datang,selesai,dibatalkan',
        ]);

        $jadwal->update($validated);

        return redirect()->back()->with('success', 'Status jadwal berhasil diperbarui.');
    }

    public function destroy(JadwalManager $jadwal)
    {
        $jadwal->delete();
        return redirect()->route('jadwal.index')->with('success', 'Jadwal berhasil dihapus.');
    }

    public function sendReminder(JadwalManager $jadwal)
    {
        // Cari Branch Manager
        $bm = User::where('role', 'branch_manager')->first();

        if (!$bm) {
            return redirect()->back()->with('error', 'Gagal mengirim pengingat: Akun Branch Manager tidak ditemukan.');
        }

        if (!$bm->email) {
            return redirect()->back()->with('error', 'Gagal mengirim pengingat: Branch Manager belum mengatur alamat email.');
        }

        try {
            Mail::to($bm->email)->send(new JadwalReminderMail($jadwal, $bm));
            return redirect()->back()->with('success', 'Email pengingat berhasil dikirim ke ' . $bm->email);
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Gagal mengirim email: Pastikan pengaturan SMTP di .env sudah benar. Detail: ' . $e->getMessage());
        }
    }
}
