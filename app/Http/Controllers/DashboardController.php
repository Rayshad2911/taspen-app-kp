<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Tamu;
use App\Models\Agenda;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function admin()
    {
        $totalTamu = Tamu::count();
        $totalAgenda = Agenda::count();
        $totalUser = User::count();
        $tamuHariIni = Tamu::whereDate('waktu_masuk', today())->count();

        // Data Grafik 7 Hari Terakhir
        $chartLabels = [];
        $chartData = [];
        for ($i = 6; $i >= 0; $i--) {
            $date = now()->subDays($i);
            $chartLabels[] = $date->format('d M');
            $chartData[] = Tamu::whereDate('waktu_masuk', $date->toDateString())->count();
        }

        return view('dashboard.admin', compact('totalTamu', 'totalAgenda', 'totalUser', 'tamuHariIni', 'chartLabels', 'chartData'));
    }

    public function sector()
    {
        $user = Auth::user();
        $totalTamu = Tamu::where('sector_id', $user->sector_id)->count();
        $totalAgenda = Agenda::where('sector_id', $user->sector_id)->count();
        $agendaMenunggu = Agenda::where('sector_id', $user->sector_id)->where('status_approval', 'menunggu')->count();
        return view('dashboard.sector', compact('totalTamu', 'totalAgenda', 'agendaMenunggu'));
    }

    public function manager()
    {
        $totalTamu = Tamu::count();
        $totalAgenda = Agenda::count();
        $agendaMenunggu = Agenda::where('status_approval', 'menunggu')->count();
        $agendaDisetujui = Agenda::where('status_approval', 'disetujui')->count();
        return view('dashboard.manager', compact('totalTamu', 'totalAgenda', 'agendaMenunggu', 'agendaDisetujui'));
    }
}