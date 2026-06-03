<?php

namespace App\Http\Controllers;

use App\Models\Agenda;
use App\Models\ApprovalLog;
use App\Models\Sector;
use App\Models\Tamu;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AgendaController extends Controller
{
    public function index(Request $request)
    {
        $user  = Auth::user();
        $query = Agenda::with(['sector', 'user', 'tamu', 'approvedBy'])->latest();

        // Sector head hanya lihat agenda sektornya
        if ($user->role === 'sector_head') {
            $query->where('sector_id', $user->sector_id);
        }

        // Filter status
        if ($request->filled('status')) {
            $query->where('status_approval', $request->status);
        }

        // Filter sektor
        if ($request->filled('sector_id') && $user->role !== 'sector_head') {
            $query->where('sector_id', $request->sector_id);
        }

        // Filter bulan/tahun
        if ($request->filled('bulan')) {
            $query->whereMonth('tanggal_mulai', $request->bulan);
        }
        if ($request->filled('tahun')) {
            $query->whereYear('tanggal_mulai', $request->tahun);
        }

        $agendas  = $query->paginate(15)->withQueryString();
        $sectors  = Sector::all();

        return view('agenda.index', compact('agendas', 'sectors'));
    }

    public function create(Request $request)
    {
        $sectors = Sector::all();
        $tamus   = Tamu::orderByDesc('waktu_masuk')->get();
        $selectedTamu = $request->get('tamu_id');
        return view('agenda.create', compact('sectors', 'tamus', 'selectedTamu'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'judul'           => 'required|string|max:255',
            'deskripsi'       => 'nullable|string',
            'jenis_agenda'    => 'required|in:internal,eksternal',
            'sector_id'       => 'required|exists:sectors,id',
            'tamu_id'         => 'nullable|exists:tamu,id',
            'tanggal_mulai'   => 'required|date',
            'tanggal_selesai' => 'nullable|date|after_or_equal:tanggal_mulai',
            'lokasi'          => 'nullable|string|max:255',
            // File validation
            'file_dokumen'    => 'nullable|file|mimes:pdf,doc,docx,jpg,jpeg,png|max:5120',
            'nomor_surat'     => 'nullable|string|max:100',
            'jenis_dokumen'   => 'nullable|string',
            'judul_dokumen'   => 'nullable|string|max:255',
        ]);

        $agenda = Agenda::create([
            'judul'           => $validated['judul'],
            'deskripsi'       => $validated['deskripsi'],
            'jenis_agenda'    => $validated['jenis_agenda'],
            'sector_id'       => $validated['sector_id'],
            'tamu_id'         => $validated['tamu_id'],
            'tanggal_mulai'   => $validated['tanggal_mulai'],
            'tanggal_selesai' => $validated['tanggal_selesai'],
            'lokasi'          => $validated['lokasi'],
            'user_id'         => Auth::id(),
            'status_approval' => 'menunggu',
        ]);

        // Handle file upload if exists
        if ($request->hasFile('file_dokumen')) {
            $path = $request->file('file_dokumen')->store('public/dokumen');
            $filePath = str_replace('public/', 'storage/', $path);

            \App\Models\Dokumen::create([
                'agenda_id'     => $agenda->id,
                'user_id'       => Auth::id(),
                'jenis_dokumen' => $validated['jenis_dokumen'] ?? 'proposal',
                'nomor_surat'   => $validated['nomor_surat'],
                'judul_dokumen' => $validated['judul_dokumen'] ?? 'Berkas Agenda',
                'file_path'     => $filePath,
            ]);
        }

        return redirect()->route('agenda.index')
            ->with('success', 'Agenda berhasil diajukan ke Branch Manager.');
    }

    public function show(Agenda $agenda)
    {
        $user = Auth::user();
        if ($user->role === 'sector_head' && $agenda->sector_id !== $user->sector_id) {
            abort(403);
        }
        $agenda->load(['sector', 'user', 'tamu', 'approvedBy', 'approvalLogs.user']);
        return view('agenda.show', compact('agenda'));
    }

    public function edit(Agenda $agenda)
    {
        if ($agenda->status_approval !== 'menunggu') {
            return redirect()->route('agenda.show', $agenda)
                ->with('error', 'Agenda yang sudah diproses tidak dapat diedit.');
        }
        $sectors = Sector::all();
        $tamus   = Tamu::orderByDesc('waktu_masuk')->get();
        return view('agenda.edit', compact('agenda', 'sectors', 'tamus'));
    }

    public function update(Request $request, Agenda $agenda)
    {
        if ($agenda->status_approval !== 'menunggu') {
            return redirect()->route('agenda.show', $agenda)
                ->with('error', 'Agenda yang sudah diproses tidak dapat diedit.');
        }

        $validated = $request->validate([
            'judul'           => 'required|string|max:255',
            'deskripsi'       => 'nullable|string',
            'jenis_agenda'    => 'required|in:internal,eksternal',
            'sector_id'       => 'required|exists:sectors,id',
            'tamu_id'         => 'nullable|exists:tamu,id',
            'tanggal_mulai'   => 'required|date',
            'tanggal_selesai' => 'nullable|date|after_or_equal:tanggal_mulai',
            'lokasi'          => 'nullable|string|max:255',
        ]);

        $agenda->update($validated);

        return redirect()->route('agenda.show', $agenda)
            ->with('success', 'Agenda berhasil diperbarui.');
    }

    public function approve(Request $request, Agenda $agenda)
    {
        $request->validate([
            'catatan' => 'nullable|string|max:500',
        ]);

        if ($agenda->status_approval !== 'menunggu') {
            return redirect()->back()->with('error', 'Agenda sudah diproses sebelumnya.');
        }

        $agenda->update([
            'status_approval' => 'disetujui',
            'approved_by'     => Auth::id(),
        ]);

        ApprovalLog::create([
            'agenda_id' => $agenda->id,
            'user_id'   => Auth::id(),
            'aksi'      => 'disetujui',
            'catatan'   => $request->catatan,
        ]);

        return redirect()->route('agenda.show', $agenda)
            ->with('success', 'Agenda berhasil disetujui.');
    }

    public function reject(Request $request, Agenda $agenda)
    {
        $request->validate([
            'catatan' => 'nullable|string|max:500',
        ]);

        if ($agenda->status_approval !== 'menunggu') {
            return redirect()->back()->with('error', 'Agenda sudah diproses sebelumnya.');
        }

        $agenda->update([
            'status_approval' => 'ditolak',
            'approved_by'     => Auth::id(),
        ]);

        ApprovalLog::create([
            'agenda_id' => $agenda->id,
            'user_id'   => Auth::id(),
            'aksi'      => 'ditolak',
            'catatan'   => $request->catatan,
        ]);

        return redirect()->route('agenda.show', $agenda)
            ->with('success', 'Agenda telah ditolak.');
    }

    public function destroy(Agenda $agenda)
    {
        if ($agenda->status_approval === 'disetujui') {
            return redirect()->route('agenda.index')
                ->with('error', 'Agenda yang sudah disetujui tidak dapat dihapus.');
        }
        $agenda->delete();
        return redirect()->route('agenda.index')
            ->with('success', 'Agenda berhasil dihapus.');
    }
}
