@extends('layouts.member')
@section('title', 'Ujian Midhang Sore')

@section('content')
<div class="member-ujian">

    <div class="m-page-header">
        <span class="m-badge">Evaluasi & Sertifikasi</span>
        <h1>Ujian Midhang Sore</h1>
        <p>Daftarkan diri Anda untuk mengikuti ujian kenaikan tingkat / evaluasi tarian pada jadwal Midhang Sore mendatang.</p>
    </div>

    @if($errors->any())
        <div style="margin-bottom:20px;padding:14px 18px;border-radius:12px;background:#FEF2F2;border:1px solid #FECACA;color:#DC2626;font-size:.85rem;font-weight:600;">
            <ul style="padding-left:18px;margin:0;">
                @foreach($errors->all() as $err)
                    <li>{{ $err }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- SYARAT KEHADIRAN --}}
    <div style="background:#fff;border-radius:18px;border:1px solid var(--border);padding:20px 24px;margin-bottom:24px;display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:16px;">
        <div style="display:flex;align-items:center;gap:16px;">
            <div style="width:52px;height:52px;border-radius:14px;background:{{ $persenKehadiran >= 75 ? '#E8F5E9' : '#FEF2F2' }};color:{{ $persenKehadiran >= 75 ? '#2E7D32' : '#DC2626' }};display:flex;align-items:center;justify-content:center;font-size:1.25rem;font-weight:900;">
                {{ round($persenKehadiran) }}%
            </div>
            <div>
                <div style="font-size:.75rem;font-weight:800;color:var(--muted);text-transform:uppercase;letter-spacing:.5px;">Syarat Kehadiran Minimal 75%</div>
                <div style="font-size:1.05rem;font-weight:800;color:var(--dark);margin-top:2px;">
                    Kehadiran Anda: {{ $persenKehadiran }}% ({{ $totalHadir }} dari {{ $totalSesi }} sesi hadir)
                </div>
                @if($persenKehadiran >= 75)
                    <div style="font-size:.82rem;color:#2E7D32;font-weight:600;margin-top:2px;">✓ Anda memenuhi syarat untuk mendaftar ujian.</div>
                @else
                    <div style="font-size:.82rem;color:#DC2626;font-weight:600;margin-top:2px;">⚠️ Kehadiran minimal 75% diperlukan sebelum dapat mendaftar ujian.</div>
                @endif
            </div>
        </div>
    </div>

    {{-- JADWAL UJIAN TERSEDIA --}}
    <div style="background:#fff;border-radius:20px;border:1px solid var(--border);overflow:hidden;margin-bottom:24px;">
        <div style="padding:20px 24px;border-bottom:1px solid var(--border);background:#FAF8F6;display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:10px;">
            <div>
                <div style="font-size:.68rem;font-weight:800;color:#4f46e5;text-transform:uppercase;letter-spacing:1px;">PENDAFTARAN DIBUKA</div>
                <h3 style="font-family:var(--font-display);font-size:1.2rem;font-weight:800;color:var(--dark);margin-top:2px;">Jadwal Ujian Midhang Sore Mendatang</h3>
            </div>
        </div>

        <div style="padding:20px 24px;">
            @if($midhangEvents->isEmpty())
                <div style="text-align:center;padding:36px 20px;background:#FAF8F6;border-radius:14px;border:1px dashed var(--border);">
                    <p style="font-weight:700;color:var(--dark);margin-bottom:4px;">Belum ada jadwal Midhang Sore mendatang</p>
                    <p style="font-size:.85rem;color:var(--muted);">Jadwal ujian akan muncul di sini setelah admin menjadwalkan event Midhang Sore.</p>
                </div>
            @else
                <div style="display:grid;grid-template-columns:repeat(auto-fill, minmax(290px, 1fr));gap:16px;">
                    @foreach($midhangEvents as $ev)
                    <div style="border:1px solid var(--border);border-radius:16px;padding:18px;background:#fff;display:flex;flex-direction:column;justify-content:space-between;gap:14px;">
                        <div>
                            <div style="display:flex;align-items:center;justify-content:space-between;gap:8px;margin-bottom:10px;">
                                <span style="background:#EEF2FF;color:#4f46e5;font-size:.7rem;font-weight:800;padding:4px 10px;border-radius:20px;">MIDHANG SORE</span>
                                <span style="font-size:.78rem;color:var(--muted);font-weight:600;">📅 {{ $ev->tanggal->format('d M Y') }}</span>
                            </div>
                            <h4 style="font-size:1.05rem;font-weight:800;color:var(--dark);margin-bottom:6px;">{{ $ev->nama }}</h4>
                            <p style="font-size:.82rem;color:var(--muted);margin-bottom:6px;">📍 {{ $ev->lokasi ?? 'Sanggar Mulya Bhakti' }}</p>
                            @if($ev->deskripsi)
                                <p style="font-size:.82rem;color:var(--text);line-height:1.5;">{{ \Illuminate\Support\Str::limit($ev->deskripsi, 110) }}</p>
                            @endif
                        </div>

                        <button type="button"
                            onclick="bukaModalDaftarUjian({{ $ev->id }}, '{{ addslashes($ev->nama) }}')"
                            style="width:100%;padding:11px 16px;border-radius:10px;border:none;font-weight:700;font-size:.875rem;cursor:{{ $persenKehadiran >= 75 ? 'pointer' : 'not-allowed' }};background:{{ $persenKehadiran >= 75 ? '#4f46e5' : '#CBD5E1' }};color:#fff;"
                            {{ $persenKehadiran < 75 ? 'disabled' : '' }}>
                            {{ $persenKehadiran >= 75 ? 'Daftar Ujian Ini →' : 'Kehadiran Belum 75%' }}
                        </button>
                    </div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>

    {{-- RIWAYAT PENDAFTARAN UJIAN --}}
    <div style="background:#fff;border-radius:20px;border:1px solid var(--border);overflow:hidden;">
        <div style="padding:20px 24px;border-bottom:1px solid var(--border);background:#FAF8F6;">
            <div style="font-size:.68rem;font-weight:800;color:var(--primary);text-transform:uppercase;letter-spacing:1px;">RIWAYAT SAYA</div>
            <h3 style="font-family:var(--font-display);font-size:1.2rem;font-weight:800;color:var(--dark);margin-top:2px;">Status & Hasil Ujian</h3>
        </div>

        <div style="padding:20px 24px;">
            @if($ujianSaya->isEmpty())
                <p style="text-align:center;color:var(--muted);padding:24px 0;font-size:.9rem;">Anda belum pernah mendaftar Ujian Midhang Sore.</p>
            @else
                <div style="display:flex;flex-direction:column;gap:12px;">
                    @foreach($ujianSaya as $uj)
                    @php
                        $badgeStyle = match($uj->status) {
                            'menunggu' => 'background:#FFF3E0;color:#E65100',
                            'diterima' => 'background:#E8F5E9;color:#2E7D32',
                            'ditolak'  => 'background:#FEF2F2;color:#DC2626',
                            default    => 'background:#F5F5F5;color:#666',
                        };
                        $badgeLabel = match($uj->status) {
                            'menunggu' => '⏳ Menunggu Konfirmasi',
                            'diterima' => '✓ Diterima',
                            'ditolak'  => '✗ Ditolak',
                            default    => $uj->status,
                        };
                    @endphp
                    <div style="padding:16px;border:1px solid var(--border);border-radius:14px;background:#FAF8F6;display:flex;flex-wrap:wrap;justify-content:space-between;align-items:center;gap:12px;">
                        <div>
                            <div style="font-weight:800;color:var(--dark);font-size:.95rem;">{{ $uj->tarian->nama ?? 'Tarian tidak tersedia' }}</div>
                            <div style="font-size:.8rem;color:var(--muted);margin-top:2px;">
                                {{ $uj->event->nama ?? 'Event tidak tersedia' }} · Kehadiran saat daftar: {{ $uj->persen_kehadiran }}%
                            </div>
                            @if($uj->status === 'ditolak' && $uj->catatan_admin)
                                <div style="margin-top:8px;font-size:.78rem;color:#b91c1c;padding:6px 10px;background:#FEF2F2;border-radius:8px;">
                                    <strong>Catatan Admin:</strong> {{ $uj->catatan_admin }}
                                </div>
                            @endif
                        </div>

                        <div style="display:flex;align-items:center;gap:10px;flex-wrap:wrap;">
                            <span style="font-size:.75rem;font-weight:800;padding:5px 12px;border-radius:20px;{{ $badgeStyle }}">
                                {{ $badgeLabel }}
                            </span>
                            @if($uj->rapor)
                                <span style="font-size:.8rem;font-weight:800;padding:5px 12px;border-radius:20px;background:{{ $uj->rapor->lulus ? '#E8F5E9' : '#FFF8E1' }};color:{{ $uj->rapor->lulus ? '#2E7D32' : '#E65100' }};">
                                    Nilai: {{ $uj->rapor->nilai_akhir }} ({{ $uj->rapor->predikat }})
                                </span>
                                @if($uj->rapor->lulus)
                                    <a href="{{ route('ujian.sertifikat', $uj->rapor->id) }}" target="_blank" style="padding:6px 14px;border-radius:8px;background:#4f46e5;color:#fff;font-size:.78rem;font-weight:700;text-decoration:none;">
                                        Download Sertifikat
                                    </a>
                                @endif
                            @endif
                        </div>
                    </div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>
</div>

{{-- MODAL PENDAFTARAN UJIAN --}}
<div id="modalMemberUjian" style="display:none;position:fixed;inset:0;background:rgba(0,0,0,0.6);z-index:9999;align-items:center;justify-content:center;padding:20px;backdrop-filter:blur(4px);">
    <div style="background:#fff;width:100%;max-width:480px;border-radius:16px;overflow:hidden;box-shadow:0 25px 50px -12px rgba(0,0,0,0.25);">
        <div style="background:#4f46e5;padding:18px 22px;display:flex;justify-content:space-between;align-items:center;">
            <h3 style="color:#fff;margin:0;font-size:1.1rem;font-weight:700;">📝 Formulir Ujian Midhang Sore</h3>
            <button type="button" onclick="tutupModalDaftarUjian()" style="background:transparent;border:none;color:#fff;font-size:1.5rem;cursor:pointer;line-height:1;">&times;</button>
        </div>
        <form action="{{ route('ujian.daftar') }}" method="POST" style="padding:24px;">
            @csrf
            <input type="hidden" name="event_id" id="memberUjianEventId">

            <div style="margin-bottom:16px;">
                <label style="display:block;font-size:.82rem;color:var(--muted);margin-bottom:4px;">Event Ujian:</label>
                <div id="memberUjianEventName" style="font-weight:800;color:var(--dark);font-size:1.05rem;"></div>
            </div>

            <div style="margin-bottom:16px;">
                <label style="display:block;font-size:.85rem;font-weight:700;margin-bottom:6px;color:var(--dark);">Tarian yang Diujikan *</label>
                <select name="tarian_id" required style="width:100%;padding:12px;border:1px solid var(--border);border-radius:10px;background:#fff;font-size:.9rem;outline:none;">
                    <option value="" disabled selected>-- Pilih Tarian --</option>
                    @foreach($tarianList as $t)
                        <option value="{{ $t->id }}">{{ $t->nama }}</option>
                    @endforeach
                </select>
            </div>

            <div style="margin-bottom:20px;">
                <label style="display:block;font-size:.85rem;font-weight:700;margin-bottom:6px;color:var(--dark);">Catatan Tambahan (Opsional)</label>
                <textarea name="catatan" rows="3" placeholder="Misal: Sudah mempelajari materi tarian ini selama 6 bulan..." style="width:100%;padding:12px;border:1px solid var(--border);border-radius:10px;font-size:.9rem;resize:vertical;outline:none;"></textarea>
            </div>

            <button type="submit" style="width:100%;border-radius:10px;background:#4f46e5;border:none;color:#fff;padding:12px;font-weight:700;font-size:.95rem;cursor:pointer;">
                Kirim Pendaftaran Ujian 🚀
            </button>
        </form>
    </div>
</div>

<script>
function bukaModalDaftarUjian(id, nama) {
    document.getElementById('memberUjianEventId').value = id;
    document.getElementById('memberUjianEventName').innerText = nama;
    document.getElementById('modalMemberUjian').style.display = 'flex';
}
function tutupModalDaftarUjian() {
    document.getElementById('modalMemberUjian').style.display = 'none';
}
</script>
@endsection
