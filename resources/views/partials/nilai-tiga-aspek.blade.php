<div style="font-size:.85rem;margin-top:8px;">
    Wiraga: <strong>{{ $rapor->nilai_wiraga ?? '—' }}</strong> ·
    Wirama: <strong>{{ $rapor->nilai_wirama ?? '—' }}</strong> ·
    Wirasa: <strong>{{ $rapor->nilai_wirasa ?? '—' }}</strong>
    @if($rapor->nilai_wiraga === null || $rapor->nilai_wirama === null || $rapor->nilai_wirasa === null)
        <p style="font-size:.75rem;">Penilaian tiga aspek belum tersedia. Nilai akhir yang ditampilkan berasal dari penilaian sebelumnya.</p>
    @endif
</div>
