<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<meta name="csrf-token" content="{{ csrf_token() }}">
<title>Admin — @yield('title','Dashboard') | Sanggar Mulya Bhakti</title>
<link rel="shortcut icon" href="{{ asset('assets/images/logosanggar.png') }}" type="image/x-icon">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700;900&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="{{ asset('css/admin.css') }}?v={{ file_exists(public_path('css/admin.css')) ? filemtime(public_path('css/admin.css')) : '1' }}">
@stack('styles')
</head>
<body class="admin-body">

{{-- ── SIDEBAR ── --}}
<aside class="sidebar" id="sidebar">
    <div class="sidebar-header">
        <div class="sidebar-logo">
            <div class="logo-icon">SMB</div>
            <div class="logo-text">
                <span class="logo-title">Sanggar Mulya</span>
                <span class="logo-sub">Admin Panel</span>
            </div>
        </div>
        <button class="sidebar-close" id="sidebarClose">✕</button>
    </div>

    <nav class="sidebar-nav">
        <div class="nav-group">
            <span class="nav-label">UTAMA</span>
            <a href="{{ route('admin.dashboard') }}" class="nav-item {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="7" height="7"/><rect x="14" y="3" width="7" height="7"/><rect x="14" y="14" width="7" height="7"/><rect x="3" y="14" width="7" height="7"/></svg>
                Dashboard
            </a>
            <a href="{{ route('admin.account.index') }}" class="nav-item {{ request()->routeIs('admin.account*') ? 'active' : '' }}">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
                Pengaturan Akun
            </a>
            <a href="{{ route('admin.backup.index') }}" class="nav-item {{ request()->routeIs('admin.backup*') ? 'active' : '' }}">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="17 8 12 3 7 8"/><line x1="12" y1="3" x2="12" y2="15"/></svg>
                Backup &amp; Restore
            </a>
        </div>
        <div class="nav-group">
            <span class="nav-label">KONTEN WEB</span>
            <a href="{{ route('admin.profil.index') }}" class="nav-item {{ request()->routeIs('admin.profil*','admin.pelatih*','admin.pengelola*','admin.jadwal*') ? 'active' : '' }}">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/><polyline points="9 22 9 12 15 12 15 22"/></svg>
                Profil Sanggar
            </a>
            <a href="{{ route('admin.event.index') }}" class="nav-item {{ request()->routeIs('admin.event.index', 'admin.event.create', 'admin.event.edit') ? 'active' : '' }}">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
                Event & Pentas
            </a>
            <a href="{{ route('admin.event.peserta.index') }}" class="nav-item {{ request()->routeIs('admin.event.peserta*') ? 'active' : '' }}">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
                Peserta Event Umum
                @php 
                    $pendingPeserta = \App\Models\PesertaEvent::where('status_pembayaran', 'menunggu_verifikasi')->count();
                @endphp
                @if($pendingPeserta > 0)
                <span class="nav-badge" style="background:#f59e0b;">{{ $pendingPeserta }}</span>
                @endif
            </a>
            <a href="{{ route('admin.tarian.index') }}" class="nav-item {{ request()->routeIs('admin.tarian*') ? 'active' : '' }}">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M9 18V5l12-2v13"/><circle cx="6" cy="18" r="3"/><circle cx="18" cy="16" r="3"/></svg>
                Arsip Tarian/Gamelan
            </a>
            <a href="{{ route('admin.topeng.index') }}" class="nav-item {{ request()->routeIs('admin.topeng*') ? 'active' : '' }}">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><path d="M12 2a10 10 0 0 1 10 10c0 5.523-4.477 10-10 10S2 17.523 2 12 6.477 2 12 2z"/><path d="M12 14c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4z"/></svg>
                Koleksi Topeng
            </a>
            <a href="{{ route('admin.galeri.index') }}" class="nav-item {{ request()->routeIs('admin.galeri*') ? 'active' : '' }}">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="18" height="18" rx="2"/><circle cx="8.5" cy="8.5" r="1.5"/><polyline points="21 15 16 10 5 21"/></svg>
                Galeri & Media
            </a>
        </div>
        <div class="nav-group">
            <span class="nav-label">MANAJEMEN</span>
            <a href="{{ route('admin.anggota.index') }}" class="nav-item {{ request()->routeIs('admin.anggota*') ? 'active' : '' }}">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
                Anggota
            </a>
            <a href="{{ route('admin.rapor.index') }}" class="nav-item {{ request()->routeIs('admin.rapor*') ? 'active' : '' }}">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path><polyline points="14 2 14 8 20 8"></polyline><line x1="16" y1="13" x2="8" y2="13"></line><line x1="16" y1="17" x2="8" y2="17"></line><polyline points="10 9 9 9 8 9"></polyline></svg>
                Rapor Pagelaran
            </a>
            <a href="{{ route('admin.ujian.list') }}" class="nav-item {{ request()->routeIs('admin.ujian*') ? 'active' : '' }}" style="{{ request()->routeIs('admin.ujian*') ? 'background:rgba(79,70,229,.15);color:#818cf8;' : '' }}">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M9 11l3 3L22 4"/><path d="M21 12v7a2 2 0 01-2 2H5a2 2 0 01-2-2V5a2 2 0 012-2h11"/></svg>
                Ujian Midhang Sore
                @php
                    $pendingUjian = \App\Models\UjianPendaftaran::where('status', 'menunggu')->count();
                @endphp
                @if($pendingUjian > 0)
                <span class="nav-badge" style="background:#4f46e5;">{{ $pendingUjian }}</span>
                @endif
            </a>
            <a href="{{ route('admin.booking.index') }}" class="nav-item {{ request()->routeIs('admin.booking*') ? 'active' : '' }}">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
                Private Sementara
                @php 
                    $pendingCount = \App\Models\PendaftaranTari::where('status', 'pending')
                        ->whereHas('user', function($q) { $q->where('tipe_anggota', 'pengunjung'); })
                        ->where(function($q) {
                            $q->whereNull('tanggal_latihan')
                              ->orWhereDate('tanggal_latihan', '>', now()->toDateString())
                              ->orWhere(function($sub) {
                                  $sub->whereDate('tanggal_latihan', '=', now()->toDateString())
                                      ->where('jam_latihan', '>', now()->format('H:i'));
                              });
                        })
                        ->count(); 
                @endphp
                <span id="sidebar-booking-badge" class="nav-badge" style="background:#8B5CF6; display: {{ $pendingCount > 0 ? 'inline-block' : 'none' }};">{{ $pendingCount }}</span>
            </a>
            <a href="{{ route('admin.pengumuman.index') }}" class="nav-item {{ request()->routeIs('admin.pengumuman*') ? 'active' : '' }}">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 19l7-7 3 3-7 7-3-3z"/><path d="M18 13l-1.5-7.5L2 2l3.5 14.5L13 18l5-5z"/><path d="M2 2l5 5"/></svg>
                Broadcast Pengumuman
            </a>
        </div>
        <div class="nav-group">
            <span class="nav-label">KEHADIRAN</span>
            <a href="{{ route('admin.kehadiran.index') }}" class="nav-item {{ request()->routeIs('admin.kehadiran.index', 'admin.kehadiran.input') ? 'active' : '' }}">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="9 11 12 14 22 4"/><path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"/></svg>
                Kelola Kehadiran
            </a>
            <a href="{{ route('admin.kehadiran.laporan') }}" class="nav-item {{ request()->routeIs('admin.kehadiran.laporan') ? 'active' : '' }}">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/><polyline points="10 9 9 9 8 9"/></svg>
                Laporan Kehadiran
            </a>
        </div>
        <div class="nav-group" style="margin-top:auto; border-top:1px solid rgba(255,255,255,.1); padding-top:16px">
            <a href="{{ route('home') }}" target="_blank" class="nav-item">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6"/><polyline points="15 3 21 3 21 9"/><line x1="10" y1="14" x2="21" y2="3"/></svg>
                Lihat Website
            </a>
            <form method="POST" action="{{ route('logout') }}" onsubmit="return confirm('Apakah Anda yakin ingin keluar dari Admin Panel?')">
                @csrf
                <button type="submit" class="nav-item nav-item--btn">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" y1="12" x2="9" y2="12"/></svg>
                    Keluar
                </button>
            </form>
        </div>
    </nav>
    <script>
    (function() {
        var sb = document.getElementById('sidebar');
        if (!sb) return;
        var saved = sessionStorage.getItem('sidebar_scroll_pos');
        if (saved !== null) {
            sb.scrollTop = parseInt(saved, 10);
        } else {
            var active = sb.querySelector('.nav-item.active');
            if (active) {
                sb.scrollTop = active.offsetTop - (sb.clientHeight / 2) + (active.clientHeight / 2);
            }
        }
        sb.addEventListener('click', function(e) {
            var link = e.target.closest('a.nav-item');
            if (link) {
                sessionStorage.setItem('sidebar_scroll_pos', sb.scrollTop);
            }
        });
        sb.addEventListener('scroll', function() {
            sessionStorage.setItem('sidebar_scroll_pos', sb.scrollTop);
        }, { passive: true });
    })();
    </script>
</aside>

{{-- ── OVERLAY ── --}}
<div class="sidebar-overlay" id="sidebarOverlay"></div>

{{-- ── MAIN ── --}}
<div class="admin-main">
    {{-- TOPBAR --}}
    <header class="topbar">
        <div class="topbar-left">
            <button class="topbar-toggle" id="sidebarToggle">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="3" y1="6" x2="21" y2="6"/><line x1="3" y1="12" x2="21" y2="12"/><line x1="3" y1="18" x2="21" y2="18"/></svg>
            </button>
            <div class="breadcrumb">
                <span>Admin</span>
                <span class="bc-sep">›</span>
                <span class="bc-current">@yield('title','Dashboard')</span>
            </div>
        </div>
        <div class="topbar-right" style="display:flex; align-items:center; gap:20px;">
            {{-- Lonceng Notifikasi Private Realtime --}}
            @php
                $notifCount = \App\Models\PendaftaranTari::where('status', 'nonaktif')
                    ->whereHas('user', function($q) { $q->where('tipe_anggota', 'pengunjung'); })
                    ->count();
            @endphp
            <div class="topbar-bell" style="position:relative;">
                <a href="{{ route('admin.booking.index') }}" id="admin-bell-link" style="color: #6B7280; display:flex; align-items:center; justify-content:center; width:38px; height:38px; border-radius:50%; background:#F3F4F6; transition:all .2s; position:relative; border: 1px solid #E5E7EB;" onmouseover="this.style.background='#E5E7EB'" onmouseout="this.style.background='#F3F4F6'">
                    <svg id="admin-bell-svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="transition: transform 0.3s ease;"><path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"/><path d="M13.73 21a2 2 0 0 1-3.46 0"/></svg>
                    <span id="admin-booking-badge" style="position:absolute; top:-2px; right:-2px; background:#EF4444; color:#fff; font-size:10px; font-weight:800; padding:2px 6px; border-radius:10px; border:2px solid #fff; line-height:1; display: {{ $notifCount > 0 ? 'inline-block' : 'none' }};">{{ $notifCount }}</span>
                </a>
            </div>

            <a href="{{ route('admin.account.index') }}" class="topbar-user" title="Pengaturan Akun Admin" style="text-decoration:none;display:flex;align-items:center;gap:12px;padding:4px 8px;border-radius:10px;transition:background .2s;" onmouseover="this.style.background='#F3F4F6'" onmouseout="this.style.background='transparent'">
                @if(Auth::user()->foto)
                    <img src="{{ asset('storage/'.Auth::user()->foto) }}" style="width:36px;height:36px;border-radius:50%;object-fit:cover;border:1px solid var(--border)">
                @else
                    <div class="user-avatar">{{ strtoupper(substr(Auth::user()->name,0,1)) }}</div>
                @endif
                <div class="user-info">
                    <span class="user-name">{{ Auth::user()->name }}</span>
                    <span class="user-role" style="display:flex;align-items:center;gap:4px;">
                        Administrator
                        <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 20h9"/><path d="M16.5 3.5a2.121 2.121 0 0 1 3 3L7 19l-4 1 1-4L16.5 3.5z"/></svg>
                    </span>
                </div>
            </a>
        </div>
    </header>

    {{-- FLASH MESSAGES --}}
    @if(session('success'))
    <div class="flash flash--success" id="flashMsg">
        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="20 6 9 17 4 12"/></svg>
        {{ session('success') }}
        <button onclick="this.parentElement.remove()" class="flash-close">✕</button>
    </div>
    @endif
    @if(session('error'))
    <div class="flash flash--error" id="flashMsg">
        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
        {{ session('error') }}
        <button onclick="this.parentElement.remove()" class="flash-close">✕</button>
    </div>
    @endif

    {{-- PAGE CONTENT --}}
    <div class="admin-content">
        @yield('content')
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="{{ asset('js/sweetalert-integration.js') }}"></script>
<script src="{{ asset('js/admin.js') }}"></script>
@stack('scripts')

{{-- Real-time Private Notification Polling & Effects --}}
<style>
@keyframes bell-shake {
    0% { transform: rotate(0); }
    15% { transform: rotate(12deg); }
    30% { transform: rotate(-12deg); }
    45% { transform: rotate(8deg); }
    60% { transform: rotate(-8deg); }
    75% { transform: rotate(4deg); }
    85% { transform: rotate(-4deg); }
    100% { transform: rotate(0); }
}
.bell-shake-animation {
    animation: bell-shake 0.6s ease-in-out;
    color: #EF4444 !important;
}
</style>
<script>
document.addEventListener('DOMContentLoaded', function() {
    let lastCount = parseInt('{{ $notifCount }}') || 0;
    
    function checkNewBookings() {
        fetch('{{ route('admin.booking.pending-count') }}')
            .then(res => res.json())
            .then(data => {
                const count = data.count;
                
                // Update Topbar Badge
                const topbarBadge = document.getElementById('admin-booking-badge');
                if (topbarBadge) {
                    topbarBadge.innerText = count;
                    topbarBadge.style.display = count > 0 ? 'inline-block' : 'none';
                }
                
                // Update Sidebar Badge
                const sidebarBadge = document.getElementById('sidebar-booking-badge');
                if (sidebarBadge) {
                    sidebarBadge.innerText = count;
                    sidebarBadge.style.display = count > 0 ? 'inline-block' : 'none';
                }
                
                // Trigger shaking effect & chime if new private request arrives!
                if (count > lastCount) {
                    const bellSvg = document.getElementById('admin-bell-svg');
                    if (bellSvg) {
                        bellSvg.classList.add('bell-shake-animation');
                        
                        // Mainkan suara bel notifikasi premium secara lembut
                        try {
                            const audio = new Audio('https://assets.mixkit.co/active_storage/sfx/2869/2869-600.wav');
                            audio.volume = 0.4;
                            audio.play();
                        } catch(e) {}
                        
                        setTimeout(() => {
                            bellSvg.classList.remove('bell-shake-animation');
                        }, 1000);
                    }
                }
                
                lastCount = count;
            })
            .catch(err => console.error('Gagal memuat notifikasi private:', err));
    }
    
    // Jalankan polling setiap 5 detik
    setInterval(checkNewBookings, 5000);
});
</script>
</body>
</html>
