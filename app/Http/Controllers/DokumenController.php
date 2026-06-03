<?php

namespace App\Http\Controllers;

use App\Models\Dokumen;
use App\Models\Agenda;
use App\Models\Tamu;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class DokumenController extends Controller
{
    public function index(Request $request)
    {
        $query = Dokumen::with(['user', 'tamu', 'agenda'])->latest();

        if ($request->filled('jenis')) {
            $query->where('jenis_dokumen', $request->jenis);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('judul_dokumen', 'like', "%{$search}%")
                  ->orWhere('nomor_surat', 'like', "%{$search}%");
            });
        }

        $dokumens = $query->paginate(15)->withQueryString();

        return view('dokumen.index', compact('dokumens'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'tamu_id'       => 'nullable|exists:tamu,id',
            'agenda_id'     => 'nullable|exists:agenda,id',
            'jenis_dokumen' => 'required|string',
            'nomor_surat'   => 'nullable|string',
            'judul_dokumen' => 'required|string|max:255',
            'file_dokumen'  => 'required|file|mimes:pdf,doc,docx,jpg,jpeg,png|max:5120',
            'keterangan'    => 'nullable|string',
        ]);

        if ($request->hasFile('file_dokumen')) {
            $path = $request->file('file_dokumen')->store('public/dokumen');
            $validated['file_path'] = str_replace('public/', 'storage/', $path);
        }

        Dokumen::create([
            'tamu_id'       => $validated['tamu_id'] ?? null,
            'agenda_id'     => $validated['agenda_id'] ?? null,
            'user_id'       => Auth::id(),
            'jenis_dokumen' => $validated['jenis_dokumen'],
            'nomor_surat'   => $validated['nomor_surat'] ?? null,
            'judul_dokumen' => $validated['judul_dokumen'],
            'file_path'     => $validated['file_path'],
            'keterangan'    => $validated['keterangan'] ?? null,
        ]);

        return redirect()->back()->with('success', 'Dokumen/Arsip berhasil diunggah.');
    }

    public function destroy(Dokumen $dokumen)
    {
        if ($dokumen->user_id !== Auth::id() && Auth::user()->role !== 'admin') {
            abort(403, 'Anda tidak memiliki akses untuk menghapus dokumen ini.');
        }

        $path = str_replace('storage/', 'public/', $dokumen->file_path);
        if (Storage::exists($path)) {
            Storage::delete($path);
        }

        $dokumen->delete();

        return redirect()->back()->with('success', 'Dokumen berhasil dihapus.');
    }
}
