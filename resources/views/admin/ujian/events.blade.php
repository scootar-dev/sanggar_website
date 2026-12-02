@extends('admin.layouts.app')
@section('title', 'Ujian Midhang Sore')

@section('content')
<div class="page-header">
    <div class="page-header-text">
        <h1>Ujian Midhang Sore 🎭</h1>
        <p>Pilih event Midhang Sore untuk meninjau pendaftaran peserta ujian dan menginput nilai.</p>
    </div>
    <div class="page-header-actions">
        <a href="{{ route('admin.event.create') }}" class="btn btn-primary">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
            Buat Event Midhang Sore
        </a>
    </div>
</div>

@php
    $totalMenunggu = $counts->sum('menunggu');
    $totalDiterima = $counts->sum('diterima');
@endphp

<div class="stat-grid" style="margin-bottom:24px;">
    <div class="stat-card">
        <div class="stat-icon stat-icon--purple">🎭</div>
        <div>
            <div class="stat-num">{{ $events->count() }}</div>
            <div class="stat-label">Event Midhang Sore</div>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon stat-icon--yellow">⏳</div>
        <div>
            <div class="stat-num">{{ $totalMenunggu }}</div>
            <div class="stat-label">Menunggu Konfirmasi</div>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon stat-icon--green">✓</div>
        <div>
            <div class="stat-num">{{ $totalDiterima }}</div>
            <div class="stat-label">Peserta Diterima</div>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <span class="card-title">Daftar Event Midhang Sore</span>
    </div>
    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>Nama Event</th>
                    <th>Tanggal</th>
                    <th>Status Event</th>
                    <th>Menunggu</th>
                    <th>Diterima</th>
                    <th>Ditolak</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($events as $ev)
                @php
                    $c = $counts->get($ev->id);
                    $menunggu = (int) ($c->menunggu ?? 0);
                    $diterima = (int) ($c->diterima ?? 0);
                    $ditolak  = (int) ($c->ditolak ?? 0);
                @endphp
                <tr>
                    <td>
                        <div style="font-weight:700;color:var(--dark);">{{ $ev->nama }}</div>
                        <div style="font-size:.78rem;color:var(--muted);">📍 {{ $ev->lokasi ?? 'Sanggar Mulya Bhakti' }}</div>
                    </td>
                    <td style="white-space:nowrap;">{{ $ev->tanggal?->format('d M Y') ?? '-' }}</td>
                    <td>
                        <span class="chip {{ $ev->status === 'selesai' ? 'chip--green' : 'chip--orange' }}">
                            {{ $ev->status === 'selesai' ? 'Selesai' : 'Mendatang' }}
                        </span>
                    </td>
                    <td><span class="chip chip--yellow">{{ $menunggu }}</span></td>
                    <td><span class="chip chip--green">{{ $diterima }}</span></td>
                    <td><span class="chip chip--red">{{ $ditolak }}</span></td>
                    <td class="td-actions">
                        <a href="{{ route('admin.ujian.index', $ev->id) }}" class="btn btn-primary btn-sm" style="background:#4f46e5;border-color:#4f46e5;">
                            👥 Kelola Peserta
                        </a>
                        @if($diterima > 0)
                        <a href="{{ route('admin.ujian.form-nilai', $ev->id) }}" class="btn btn-secondary btn-sm">
                            🖊️ Input Nilai
                        </a>
                        @endif
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7">
                        <div class="empty-state">
                            <h3>Belum ada event Midhang Sore</h3>
                            <p>Buat event dengan kategori <strong>Midhang Sore</strong> terlebih dahulu agar anggota tetap dapat mendaftar ujian.</p>
                            <a href="{{ route('admin.event.create') }}" class="btn btn-primary">+ Buat Event Midhang Sore</a>
                        </div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
