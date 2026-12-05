@extends('layouts.app')
@section('title', 'Arsip Digital Tarian/Gamelan Indramayu')
@section('content')

{{-- HERO --}}
<section class="page-hero page-hero--archive">
    <div class="page-hero__bg page-hero__bg--archive"></div>
    <div class="container page-hero__inner">
        <span class="badge">Arsip Digital</span>
        <h1 class="page-hero__title">Tarian &amp; Gamelan <br><em>Tradisional</em></h1>
        <p class="page-hero__sub">Memperkenalkan dan melestarikan kekayaan seni tarian dan gamelan tradisional warisan leluhur yang tak ternilai.</p>
        <div class="archive-search-wrap">
            <div class="archive-search">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#7A7A7A" stroke-width="2"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
                <input type="text" id="searchInput" placeholder="Cari nama tarian atau gamelan..." class="archive-search-input">
            </div>
        </div>
    </div>
</section>

{{-- FILTER --}}
<div class="filter-bar">
    <div class="container filter-bar__inner">
        <button class="filter-btn active" data-filter="semua">Semua Tarian/Gamelan</button>
        <button class="filter-btn" data-filter="sakral">🌿 Sakral</button>
        <button class="filter-btn" data-filter="hiburan">🎭 Hiburan</button>
        <button class="filter-btn" data-filter="penyambutan">🌺 Penyambutan</button>
        <button class="filter-btn" data-filter="ritual">🔥 Ritual</button>
        <button class="filter-btn" data-filter="perang">⚔️ Perang</button>
    </div>
</div>
@php
    $labels = [
        'tari'    => ['title' => 'Koleksi Tarian', 'sub' => 'Setiap gerakan menyimpan cerita, setiap tarian adalah doa dari leluhur.'],
        'gamelan' => ['title' => 'Koleksi Gamelan & Musik', 'sub' => 'Alunan instrumen tradisional yang mengiringi langkah para penari.'],
    ];
@endphp

@foreach($tarianGrouped as $jenis => $items)
<section class="section {{ $loop->even ? 'bg-soft' : '' }}">
    <div class="container">
        <div class="section-header">
            <span class="badge">{{ $labels[$jenis]['title'] ?? ucfirst($jenis) }}</span>
            <h2 class="section-heading">{{ $labels[$jenis]['title'] ?? ucfirst($jenis) }}</h2>
            <p class="section-sub">{{ $labels[$jenis]['sub'] ?? 'Warisan seni budaya kebanggaan Indramayu.' }}</p>
        </div>

        <div class="tarian-grid archive-mobile-grid">
            @foreach($items as $t)
            @php 
                $catColor=['sakral'=>'event-cat--sakral','hiburan'=>'event-cat--hiburan','penyambutan'=>'event-cat--penyambutan','ritual'=>'event-cat--ritual','perang'=>'event-cat--perang']; 
                // Global index for modal
                $globalIdx = $t->id;
            @endphp
            <div class="tari-card {{ $t->unggulan ? 'tari-card--featured' : '' }}"
                 data-cat="{{ $t->kategori }}"
                 data-nama="{{ strtolower($t->nama) }}">
                <div class="tari-thumb" style="position:relative">
                    @if($t->foto)
                        <img src="{{ asset('storage/'.$t->foto) }}" alt="{{ $t->nama }}"
                             class="img-placeholder--tari"
                             style="width:100%;height:220px;object-fit:cover;border-radius:var(--radius) var(--radius) 0 0">
                    @else
                        <div class="img-placeholder img-placeholder--tari" style="width:100%;height:220px;border-radius:var(--radius) var(--radius) 0 0;display:flex;align-items:center;justify-content:center;background:linear-gradient(135deg,#1a1a1a,#2d2d2d)">
                            <svg width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="1.5"><polygon points="5 3 19 12 5 21 5 3"/></svg>
                        </div>
                    @endif
                    @if($t->video_url)
                        <div class="video-play-overlay">
                            <div class="video-play-btn">
                                <svg width="28" height="28" viewBox="0 0 24 24" fill="white"><polygon points="5 3 19 12 5 21 5 3"/></svg>
                            </div>
                            <span style="font-size:0.75rem;font-weight:600;margin-top:6px;">Tonton Video</span>
                        </div>
                    @endif
                    @if($t->unggulan)
                        <span class="tari-featured-badge">★ Unggulan</span>
                    @endif
                    <span class="tari-cat-badge event-cat {{ $catColor[$t->kategori] ?? '' }}">{{ ucfirst($t->kategori) }}</span>
                </div>
                <div class="tari-body">
                    <h3 class="tari-nama">{{ $t->nama }}</h3>
                    <p class="tari-asal">📍 {{ $t->asal }}</p>
                    <p class="tari-desc">{{ Str::limit($t->deskripsi, 120) }}</p>
                    <div class="tari-meta-row">
                        @if($t->fungsi)<span class="tari-meta-item">🎭 {{ $t->fungsi }}</span>@endif
                        @if($t->durasi)<span class="tari-meta-item">⏱ {{ $t->durasi }}</span>@endif
                    </div>
                    <button class="btn-detail" onclick="openModal('tarian', {{ $t->id }})">Lihat Selengkapnya →</button>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>
@endforeach

<style>
    .bg-soft { background: var(--bg-soft); }
    @media (max-width: 767px) {
        .archive-mobile-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 12px;
            align-items: stretch;
        }
        .archive-mobile-grid .tari-card { min-width: 0; max-width: none; display: flex; flex-direction: column; border-radius: 16px; }
        .archive-mobile-grid > .tari-card:last-child:nth-child(odd) { grid-column: 1 / -1; width: calc((100% - 12px) / 2); justify-self: center; }
        .archive-mobile-grid .tari-thumb .img-placeholder--tari { display: block; height: auto !important; aspect-ratio: 1 / 1; border-radius: 14px 14px 0 0 !important; }
        .archive-mobile-grid .tari-body { padding: 12px 10px; display: flex; flex-direction: column; flex: 1; min-width: 0; overflow-wrap: anywhere; }
        .archive-mobile-grid .tari-nama { font-size: clamp(.95rem, 3.5vw, 1.1rem); line-height: 1.35; }
        .archive-mobile-grid .tari-asal { font-size: .72rem; margin-bottom: 8px; }
        .archive-mobile-grid .tari-desc { font-size: .78rem; line-height: 1.5; margin-bottom: 10px; }
        .archive-mobile-grid .tari-meta-row { margin-bottom: 12px; }
        .archive-mobile-grid .tari-meta-item { font-size: .7rem; }
        .archive-mobile-grid .btn-detail { min-height: 44px; margin-top: auto; padding: 8px 6px; font-size: .72rem; border-radius: 10px; white-space: normal; }
        .archive-mobile-grid .tari-featured-badge { top: 8px; left: 8px; max-width: calc(100% - 16px); font-size: .62rem; padding: 4px 6px; }
        .archive-mobile-grid .tari-cat-badge { top: auto; bottom: 8px; right: 8px; max-width: calc(100% - 16px); font-size: .62rem; padding: 4px 6px; white-space: normal; overflow-wrap: anywhere; }
    }
</style>

{{-- TOPENG --}}
<section class="section" style="background: #fff; border-top: 1px solid var(--border);">
    <div class="container">
        <div class="section-header">
            <span class="badge">Koleksi Topeng</span>
            <h2 class="section-heading">Topeng Tradisional (Panca Wanda)</h2>
            <p class="section-sub">Mengenal karakter manusia melalui rupa dan warna topeng.</p>
        </div>

        @if($topeng->count())
        <div class="tarian-grid archive-mobile-grid">
            @foreach($topeng as $tp)
            <div class="tari-card" data-nama="{{ strtolower($tp->nama) }}">
                <div class="tari-thumb" style="position:relative">
                    @if($tp->foto)
                        <img src="{{ asset('storage/'.$tp->foto) }}" alt="{{ $tp->nama }}"
                             class="img-placeholder--tari"
                             style="width:100%;height:220px;object-fit:contain;background:#f8f8f8;border-radius:var(--radius) var(--radius) 0 0">
                    @else
                        <div class="img-placeholder img-placeholder--tari" style="width:100%;height:220px;border-radius:var(--radius) var(--radius) 0 0;display:flex;align-items:center;justify-content:center;background:linear-gradient(135deg,#2c3e50,#34495e)">
                            <svg width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="1.5"><circle cx="12" cy="12" r="10"/><path d="M12 2a10 10 0 0 1 10 10c0 5.523-4.477 10-10 10S2 17.523 2 12 6.477 2 12 2z"/></svg>
                        </div>
                    @endif
                    <span class="tari-cat-badge event-cat chip--purple">Topeng</span>
                </div>
                <div class="tari-body">
                    <h3 class="tari-nama">{{ $tp->nama }}</h3>
                    <p class="tari-asal">🎨 Warna: {{ $tp->warna }}</p>
                    <p class="tari-desc"><strong>Watak:</strong> {{ $tp->karakter }}</p>
                    <button class="btn-detail" onclick="openModal('topeng', {{ $tp->id }})">Lihat Selengkapnya →</button>
                </div>
            </div>
            @endforeach
        </div>
        @else
        <div style="text-align:center;padding:40px 20px;color:var(--muted)">
            <p>Belum ada data topeng.</p>
        </div>
        @endif
    </div>
</section>

{{-- MODAL --}}
<div class="modal-overlay" id="modalOverlay" onclick="closeModal()">
    <div class="modal-box" onclick="event.stopPropagation()">
        <button class="modal-close" onclick="closeModal()">✕</button>
        <div id="modalContent"></div>
    </div>
</div>

{{-- DATA JSON --}}
<script>
@php
    $tarianDataMap = [];
    foreach($tarianGrouped as $group) {
        foreach($group as $t) {
            $tarianDataMap[$t->id] = [
                'nama'      => $t->nama,
                'asal'      => $t->asal,
                'cat'       => ucfirst($t->kategori),
                'deskripsi' => $t->deskripsi,
                'fungsi'    => $t->fungsi,
                'kostum'    => $t->kostum,
                'durasi'    => $t->durasi,
                'foto'      => $t->foto ? asset('storage/'.$t->foto) : null,
                'video'     => $t->youtube_embed_url,
            ];
        }
    }

    $topengDataMap = [];
    foreach($topeng as $tp) {
        $topengDataMap[$tp->id] = [
            'nama'      => $tp->nama,
            'warna'     => $tp->warna,
            'karakter'  => $tp->karakter,
            'filosofi'  => $tp->filosofi,
            'deskripsi' => $tp->deskripsi,
            'foto'      => $tp->foto ? asset('storage/'.$tp->foto) : null,
        ];
    }
@endphp

    // Data Tarian
    const tarianData = @json($tarianDataMap);
    // Data Topeng
    const topengData = @json($topengDataMap);


function openModal(type, id) {
    let t, fotoHtml, bodyHtml;
    const escapeHtml = value => String(value ?? '').replace(/[&<>"']/g, char => ({'&':'&amp;', '<':'&lt;', '>':'&gt;', '"':'&quot;', "'":'&#39;'}[char]));
    const safeData = item => {
        const data = {...item};
        for (const key of ['foto', 'video']) {
            try {
                const url = new URL(data[key], window.location.origin);
                if (!data[key] || !['https:', 'http:'].includes(url.protocol)) data[key] = '';
                else if (key === 'video' && !['www.youtube.com', 'youtube.com', 'www.youtube-nocookie.com'].includes(url.hostname)) data[key] = '';
            } catch (_) { data[key] = ''; }
        }
        return Object.fromEntries(Object.entries(data).map(([key, value]) => [key, escapeHtml(value)]));
    };
    
    if (type === 'tarian') {
        t = safeData(tarianData[id]);
        fotoHtml = t.foto
            ? `<div style="width:100%; height:340px; background:#f8f8f8; display:flex; align-items:center; justify-content:center; overflow:hidden; border-radius:var(--radius) var(--radius) 0 0;">
                    <img src="${t.foto}" 
                        alt="${t.nama}"
                        style="display:block; max-width:90%; max-height:300px; width:auto; height:auto; object-fit:contain; margin:0 auto;">
                </div>`
            : `<div class="img-placeholder img-placeholder--modal">
                    <svg width="64" height="64" viewBox="0 0 24 24" fill="none" stroke="#C65D2E" stroke-width="1.5">
                        <circle cx="12" cy="12" r="10"/>
                        <path d="M12 2a10 10 0 0 1 10 10c0 5.523-4.477 10-10 10S2 17.523 2 12 6.477 2 12 2z"/>
                    </svg>
                </div>`;
        const videoHtml = t.video
            ? `<div class="modal-video-wrap" style="margin-top:20px">
                   <h4 class="modal-section-title">🎬 Video Tarian</h4>
                   <div class="video-embed">
                       <iframe src="${t.video}?rel=0&modestbranding=1" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>
                   </div>
               </div>`
            : `<p class="no-video" style="margin-top:20px">📹 Video belum tersedia untuk item ini.</p>`;

        bodyHtml = `
            <div class="modal-body">
                <span class="badge">${t.cat}</span>
                <h2 class="modal-title">${t.nama}</h2>
                <p class="modal-asal">📍 ${t.asal}</p>
                <p class="modal-desc">${t.deskripsi}</p>
                <div class="modal-info-grid">
                    ${t.fungsi ? `<div class="mig-item"><strong>Fungsi</strong><span>${t.fungsi}</span></div>` : ''}
                    ${t.kostum ? `<div class="mig-item"><strong>Kostum</strong><span>${t.kostum}</span></div>` : ''}
                    ${t.durasi ? `<div class="mig-item"><strong>Durasi</strong><span>${t.durasi}</span></div>` : ''}
                </div>
                ${videoHtml}
            </div>`;
    } else {
        t = safeData(topengData[id]);
        fotoHtml = t.foto
            ? `<div style="background:#f8f8f8;text-align:center"><img src="${t.foto}" alt="${t.nama}" style="width:auto;max-width:100%;height:300px;object-fit:contain;padding:20px"></div>`
            : `<div class="img-placeholder img-placeholder--modal"><svg width="64" height="64" viewBox="0 0 24 24" fill="none" stroke="#C65D2E" stroke-width="1.5"><circle cx="12" cy="12" r="10"/><path d="M12 2a10 10 0 0 1 10 10c0 5.523-4.477 10-10 10S2 17.523 2 12 6.477 2 12 2z"/></svg></div>`;
        
        bodyHtml = `
            <div class="modal-body">
                <span class="badge" style="background:var(--primary);color:white">Koleksi Topeng</span>
                <h2 class="modal-title">${t.nama}</h2>
                <p class="modal-asal">🎨 Warna: ${t.warna}</p>
                <div style="background:rgba(0,0,0,0.03);padding:20px;border-radius:12px;margin:20px 0">
                    <h4 style="margin-bottom:8px;font-family:var(--font-display)">Watak & Karakter</h4>
                    <p style="font-style:italic;color:var(--primary);font-weight:600">${t.karakter}</p>
                </div>
                <h4 style="margin-bottom:8px;font-family:var(--font-display)">Filosofi</h4>
                <p class="modal-desc">${t.filosofi || 'Belum ada data filosofi.'}</p>
                <p class="modal-desc" style="margin-top:10px">${t.deskripsi || ''}</p>
            </div>`;
    }

    document.getElementById('modalContent').innerHTML = fotoHtml + bodyHtml;
    document.getElementById('modalOverlay').classList.add('active');
    document.body.style.overflow = 'hidden';
}

function closeModal() {
    document.getElementById('modalOverlay').classList.remove('active');
    document.body.style.overflow = '';
    const iframe = document.querySelector('.modal-box iframe');
    if (iframe) iframe.src = iframe.src;
}

// Search
document.getElementById('searchInput')?.addEventListener('input', function () {
    const q = this.value.toLowerCase();
    
    // Sembunyikan/Tampilkan kartu berdasarkan nama
    document.querySelectorAll('.tari-card').forEach(c => {
        c.style.display = c.dataset.nama?.includes(q) ? '' : 'none';
    });

    // Sembunyikan/Tampilkan section jika tidak ada isi yang cocok
    document.querySelectorAll('.section').forEach(sec => {
        const hasVisibleCards = Array.from(sec.querySelectorAll('.tari-card')).some(c => c.style.display !== 'none');
        sec.style.display = hasVisibleCards ? '' : 'none';
    });
});

// Filter
document.querySelectorAll('.filter-btn').forEach(btn => {
    btn.addEventListener('click', () => {
        document.querySelectorAll('.filter-btn').forEach(b => b.classList.remove('active'));
        btn.classList.add('active');
        const f = btn.dataset.filter;
        
        // Filter kartu
        document.querySelectorAll('.tari-card').forEach(c => {
            if (!c.dataset.cat) return; // Skip topeng cards
            c.style.display = (f === 'semua' || c.dataset.cat === f) ? '' : 'none';
        });

        // Sembunyikan section yang kosong (kecuali section Topeng jika filter bukan 'semua')
        document.querySelectorAll('.section').forEach(sec => {
            const hasVisibleCards = Array.from(sec.querySelectorAll('.tari-card')).some(c => c.style.display !== 'none');
            sec.style.display = hasVisibleCards ? '' : 'none';
        });
    });
});

document.addEventListener('keydown', e => { if (e.key === 'Escape') closeModal(); });
</script>

@endsection
