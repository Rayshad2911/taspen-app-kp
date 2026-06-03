<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Taspen KC Palembang</title>
    <!-- Cache-busting CSS -->
    <link rel="stylesheet" href="{{ asset('css/app.css?v=' . time()) }}">
    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body>
    <!-- Animated Background Decorations -->
    <div class="bg-decoration-1"></div>
    <div class="bg-decoration-2"></div>

    <div class="app-container">
        <!-- Floating Glass Sidebar -->
        <aside class="sidebar">
            <div class="sidebar-header" style="padding-top: 40px; padding-bottom: 20px;">
                <img src="{{ asset('img/logo_taspen.png') }}" alt="Logo Taspen" style="height: 70px; width: auto; display: block; margin: 0 auto 15px; filter: drop-shadow(0 2px 10px rgba(0,0,0,0.2));">
                <p style="color: #fff; font-weight: 700; letter-spacing: 1px; font-size: 13px; opacity: 0.9;">KC PALEMBANG</p>
            </div>
            <nav class="sidebar-nav">
                @if(Auth::user()->role === 'admin')
                    <a href="{{ route('dashboard.admin') }}" class="{{ request()->routeIs('dashboard.admin') ? 'active' : '' }}">
                        <span class="nav-icon">&#9672;</span> Dashboard Utama
                    </a>
                    <a href="{{ route('tamu.index') }}" class="{{ request()->routeIs('tamu.*') ? 'active' : '' }}">
                        <span class="nav-icon">&#9672;</span> Buku Tamu
                    </a>
                    <a href="{{ route('jadwal.index') }}" class="{{ request()->routeIs('jadwal.*') ? 'active' : '' }}">
                        <span class="nav-icon">&#9672;</span> Kelola Jadwal BM
                    </a>
                    <a href="{{ route('agenda.index') }}" class="{{ request()->routeIs('agenda.*') ? 'active' : '' }}">
                        <span class="nav-icon">&#9672;</span> Agenda Kegiatan
                    </a>
                    <a href="{{ route('dokumen.index') }}" class="{{ request()->routeIs('dokumen.*') ? 'active' : '' }}">
                        <span class="nav-icon">&#9672;</span> Brankas Arsip
                    </a>
                    <a href="{{ route('user.index') }}" class="{{ request()->routeIs('user.*') ? 'active' : '' }}">
                        <span class="nav-icon">&#9672;</span> Kelola User
                    </a>
                @elseif(Auth::user()->role === 'sector_head')
                    <a href="{{ route('dashboard.sector') }}" class="{{ request()->routeIs('dashboard.sector') ? 'active' : '' }}">
                        <span class="nav-icon">&#9672;</span> Ringkasan
                    </a>
                    <a href="{{ route('tamu.index') }}" class="{{ request()->routeIs('tamu.*') ? 'active' : '' }}">
                        <span class="nav-icon">&#9672;</span> Tamu Sektor
                    </a>
                    <a href="{{ route('agenda.index') }}" class="{{ request()->routeIs('agenda.*') ? 'active' : '' }}">
                        <span class="nav-icon">&#9672;</span> Agenda Sektor
                    </a>
                    <a href="{{ route('dokumen.index') }}" class="{{ request()->routeIs('dokumen.*') ? 'active' : '' }}">
                        <span class="nav-icon">&#9672;</span> Arsip Sektor
                    </a>
                @elseif(Auth::user()->role === 'branch_manager')
                    <a href="{{ route('dashboard.manager') }}" class="{{ request()->routeIs('dashboard.manager') ? 'active' : '' }}">
                        <span class="nav-icon">&#9672;</span> Ringkasan
                    </a>
                    <a href="{{ route('jadwal.manager') }}" class="{{ request()->routeIs('jadwal.manager') ? 'active' : '' }}">
                        <span class="nav-icon">&#9672;</span> Jadwal Saya
                    </a>
                    <a href="{{ route('agenda.index') }}" class="{{ request()->routeIs('agenda.*') ? 'active' : '' }}">
                        <span class="nav-icon">&#9672;</span> Pantau Agenda
                    </a>
                    <a href="{{ route('dokumen.index') }}" class="{{ request()->routeIs('dokumen.*') ? 'active' : '' }}">
                        <span class="nav-icon">&#9672;</span> Pantau Arsip
                    </a>
                @endif
            </nav>
            <div class="sidebar-footer">
                <p>{{ Auth::user()->nama }}</p>
                <span class="badge badge-secondary">{{ strtoupper(str_replace('_', ' ', Auth::user()->role)) }}</span>
                
                <a href="{{ route('profile.edit') }}" class="btn btn-sm" style="display: block; width: 100%; margin-bottom: 8px; background: rgba(255,255,255,0.15); color: #fff; font-weight: normal;">
                    Profil Saya
                </a>
                
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="btn btn-sm" style="width: 100%; background: #e74c3c; color: white;">Logout</button>
                </form>
            </div>
        </aside>

        <!-- Main Content Area -->
        <main class="main-content" style="padding-top: 20px;">
            <!-- Top Header Bar -->
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px; padding: 0 5px;">
                <div style="display: flex; align-items: center; gap: 15px;">
                    <a href="javascript:history.back()" style="text-decoration: none; width: 40px; height: 40px; background: white; border-radius: 12px; display: flex; align-items: center; justify-content: center; box-shadow: 0 2px 8px rgba(0,0,0,0.05); color: var(--taspen-blue); transition: var(--transition);" onmouseover="this.style.transform='translateX(-3px)'; this.style.boxShadow='0 4px 12px rgba(0,0,0,0.1)'" onmouseout="this.style.transform='translateX(0)'; this.style.boxShadow='0 2px 8px rgba(0,0,0,0.05)'">
                        <span style="font-size: 18px; font-weight: bold;">&larr;</span>
                    </a>
                    <h4 style="color: var(--text-muted); font-weight: 500; font-size: 14px;">{{ now()->translatedFormat('l, d F Y') }}</h4>
                </div>
                <div style="display: flex; align-items: center; gap: 20px;">
                    <!-- Notification Bell -->
                    <div style="position: relative;" id="notifContainer">
                        <div id="notifBell" style="cursor: pointer; font-size: 20px; transition: var(--transition); padding: 5px;" onclick="toggleNotif()">
                            🔔
                            <span style="position: absolute; top: 0; right: 0; background: #e74c3c; color: white; border-radius: 50%; width: 18px; height: 18px; font-size: 10px; display: flex; align-items: center; justify-content: center; font-weight: bold; border: 2px solid white;">3</span>
                        </div>
                        
                        <!-- Dropdown Menu -->
                        <div id="notifDropdown" style="display: none; position: absolute; top: 40px; right: 0; width: 300px; background: white; border-radius: 15px; box-shadow: 0 10px 25px rgba(0,0,0,0.1); border: 1px solid #e2e8f0; z-index: 1000; overflow: hidden; animation: slideUp 0.3s ease-out;">
                            <div style="padding: 15px; border-bottom: 1px solid #f1f5f9; background: #f8fafc; font-weight: 700; color: var(--taspen-blue); display: flex; justify-content: space-between;">
                                <span>Notifikasi Terkini</span>
                                <span style="font-size: 10px; color: var(--taspen-gold); cursor: pointer;">Tandai Dibaca</span>
                            </div>
                            <div style="max-height: 350px; overflow-y: auto;">
                                <div style="padding: 15px; border-bottom: 1px solid #f1f5f9; cursor: pointer; transition: 0.2s;" onmouseover="this.style.background='#f8fafc'" onmouseout="this.style.background='white'">
                                    <strong style="display: block; font-size: 13px;">📌 Agenda Baru Perlu Review</strong>
                                    <small style="color: #64748b; font-size: 11px;">Sektor Layanan mengajukan agenda Senam Rutin.</small>
                                </div>
                                <div style="padding: 15px; border-bottom: 1px solid #f1f5f9; cursor: pointer; transition: 0.2s;" onmouseover="this.style.background='#f8fafc'" onmouseout="this.style.background='white'">
                                    <strong style="display: block; font-size: 13px;">✅ Agenda Disetujui</strong>
                                    <small style="color: #64748b; font-size: 11px;">Agenda Rapat Koordinasi telah disetujui BM.</small>
                                </div>
                                <div style="padding: 15px; cursor: pointer; transition: 0.2s;" onmouseover="this.style.background='#f8fafc'" onmouseout="this.style.background='white'">
                                    <strong style="display: block; font-size: 13px;">📅 Jadwal Mendatang</strong>
                                    <small style="color: #64748b; font-size: 11px;">Anda memiliki jadwal rapat dalam 1 jam lagi.</small>
                                </div>
                            </div>
                            <a href="#" style="display: block; text-align: center; padding: 12px; background: #f8fafc; color: var(--taspen-blue); font-size: 12px; font-weight: 600; text-decoration: none; border-top: 1px solid #f1f5f9;">Lihat Semua Notifikasi</a>
                        </div>
                    </div>

                    <script>
                        function toggleNotif() {
                            const dropdown = document.getElementById('notifDropdown');
                            const isVisible = dropdown.style.display === 'block';
                            dropdown.style.display = isVisible ? 'none' : 'block';
                        }
                        
                        // Menutup dropdown jika klik di luar
                        window.onclick = function(event) {
                            if (!event.target.closest('#notifContainer')) {
                                document.getElementById('notifDropdown').style.display = 'none';
                            }
                        }
                    </script>

                    <div style="width: 1px; height: 25px; background: #e2e8f0;"></div>
                    <div style="display: flex; align-items: center; gap: 10px;">
                        <div style="width: 35px; height: 35px; background: var(--taspen-blue); border-radius: 10px; display: flex; align-items: center; justify-content: center; color: white; font-weight: bold; font-size: 14px;">
                            {{ substr(Auth::user()->nama, 0, 1) }}
                        </div>
                    </div>
                </div>
            </div>

            @if(session('success'))
                <div class="alert alert-success">
                    <svg width="20" height="20" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                    {{ session('success') }}
                </div>
            @endif
            @if(session('error'))
                <div class="alert alert-danger">
                    <svg width="20" height="20" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                    {{ session('error') }}
                </div>
            @endif
            @if($errors->any())
                <div class="alert alert-danger">
                    <svg width="20" height="20" fill="none" stroke="currentColor" viewBox="0 0 24 24" style="flex-shrink: 0; margin-top: 3px;"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
                    <ul style="margin-left: 10px; list-style-position: inside;">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @yield('content')
        </main>
    </div>
</body>
</html>