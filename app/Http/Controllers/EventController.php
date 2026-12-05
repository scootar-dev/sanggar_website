<?php
namespace App\Http\Controllers;
use App\Models\Event;

class EventController extends Controller {
    public function index() {
        Event::autoUpdateStatus();
        $umum = Event::where('status', '!=', 'pending_approval')->where('status', '!=', 'selesai')->whereDate('tanggal', '>=', now())->where('kategori', 'umum')->orderBy('tanggal')->get();
        $midhang = Event::where('status', '!=', 'pending_approval')->where('status', '!=', 'selesai')->whereDate('tanggal', '>=', now())->where('kategori', 'midhang_sore')->orderBy('tanggal')->get();
        $studi = Event::where('status', '!=', 'pending_approval')->where('status', '!=', 'selesai')->whereDate('tanggal', '>=', now())->where('kategori', 'studi_budaya')->orderBy('tanggal')->get();
        $pagelaran = Event::where('status', '!=', 'pending_approval')->where('status', '!=', 'selesai')->whereDate('tanggal', '>=', now())->where('kategori', 'pagelaran')->orderBy('tanggal')->get();
        $tarianUjianPerEvent = $midhang->mapWithKeys(fn ($event) => [
            $event->id => $event->tarianUjianTersedia()->get(['id', 'nama']),
        ]);
        return view('pages.event', compact('umum', 'midhang', 'studi', 'pagelaran', 'tarianUjianPerEvent'));
    }

    public function ajukan(\Illuminate\Http\Request $request) {
        // Normalisasi URL jika pengaju lupa menambahkan https://
        foreach (['portofolio_link', 'sinopsis_link'] as $linkField) {
            $val = trim((string) $request->input($linkField, ''));
            if ($val !== '' && !preg_match('~^https?://~i', $val)) {
                $request->merge([$linkField => 'https://' . $val]);
            }
        }

        $validated = $request->validate([
            'nama_pengaju'      => 'required|string|max:255',
            'foto_pengaju'      => 'required|image|mimes:jpg,jpeg,png,webp|max:5120',
            'no_hp_pengaju'     => 'required|string|max:30',
            'nama'              => 'required|string|max:255',
            'portofolio_link'   => 'nullable|url|max:2000',
            'sinopsis_link'     => 'nullable|url|max:2000',
            'catatan_pengaju'   => 'nullable|string|max:2000',
            'bulan_pelaksanaan' => 'required|string|in:Juli,Desember',
        ], [
            'nama_pengaju.required'      => 'Nama pengaju / komunitas wajib diisi.',
            'foto_pengaju.required'      => 'Foto diri / perwakilan wajib diunggah.',
            'foto_pengaju.image'         => 'Foto perwakilan harus berupa file gambar.',
            'foto_pengaju.mimes'         => 'Foto harus berformat JPG, JPEG, PNG, atau WEBP.',
            'foto_pengaju.max'           => 'Ukuran foto maksimal 5 MB.',
            'no_hp_pengaju.required'     => 'Nomor WhatsApp wajib diisi.',
            'nama.required'              => 'Judul karya / workshop wajib diisi.',
            'portofolio_link.url'        => 'Link portofolio / logo komunitas harus berupa URL yang valid (misal: https://...).',
            'sinopsis_link.url'          => 'Link sinopsis harus berupa URL yang valid (misal: https://...).',
            'bulan_pelaksanaan.required' => 'Bulan pelaksanaan wajib dipilih.',
            'bulan_pelaksanaan.in'       => 'Bulan pelaksanaan harus Juli atau Desember.',
        ]);

        if ($request->hasFile('foto_pengaju')) {
            $file = $request->file('foto_pengaju');
            if (!$file->isValid()) {
                return back()->withInput()->with('error', 'Gagal mengunggah foto perwakilan. Pastikan ukuran file maksimal 5 MB.');
            }
            $storedPath = $file->store('pengaju', 'public');
            if (!$storedPath) {
                return back()->withInput()->with('error', 'Gagal menyimpan foto perwakilan ke server.');
            }
            $validated['foto_pengaju'] = $storedPath;
        }

        $bulan = $request->input('bulan_pelaksanaan');
        $catatan = $request->input('catatan_pengaju');
        $validated['catatan_pengaju'] = "Bulan Pilihan: " . $bulan . ($catatan ? "\nCatatan: " . $catatan : "");

        unset($validated['bulan_pelaksanaan']);

        $validated['tanggal'] = now()->addMonth()->toDateString(); // Admin will edit this later
        $validated['status'] = 'pending_approval';
        $validated['is_external'] = true;
        $validated['lokasi'] = 'Sanggar Mulya Bhakti'; // Default location
        $validated['kategori'] = 'midhang_sore';
        $validated['level'] = 'Lokal';

        Event::create($validated);

        return back()->with('success', 'Pengajuan Anda berhasil dikirim! Kami akan menghubungi Anda melalui WhatsApp setelah melakukan review.');
    }

    public function daftar(\Illuminate\Http\Request $request) {
        $validated = $request->validate([
            'event_id'      => 'required|exists:events,id',
            'nama_peserta'  => 'required|string|max:255',
            'no_hp'         => 'required|string|max:30',
            'asal_instansi' => 'nullable|string|max:255',
            'bukti_transfer'=> 'nullable|image|mimes:jpg,jpeg,png,webp|max:5120'
        ], [
            'bukti_transfer.image' => 'Bukti transfer harus berupa gambar.',
            'bukti_transfer.mimes' => 'Bukti transfer harus berformat JPG, JPEG, PNG, atau WEBP.',
            'bukti_transfer.max'   => 'Ukuran bukti transfer maksimal 5 MB.',
        ]);

        $event = Event::findOrFail($request->event_id);
        abort_unless($event->status === 'akan_datang' && $event->tanggal->endOfDay()->isFuture(), 422, 'Pendaftaran event sudah ditutup.');
        
        $validated['order_id'] = 'EVT-' . \Illuminate\Support\Str::uuid();
        
        if ($request->hasFile('bukti_transfer')) {
            $file = $request->file('bukti_transfer');
            if (!$file->isValid()) {
                return back()->withInput()->with('error', 'Gagal mengunggah bukti transfer. Pastikan ukuran file maksimal 5 MB.');
            }
            $storedPath = $file->store('bukti_transfer', 'public');
            if (!$storedPath) {
                return back()->withInput()->with('error', 'Gagal menyimpan bukti transfer ke server.');
            }
            $validated['bukti_transfer'] = $storedPath;
            $validated['status_pembayaran'] = 'menunggu_verifikasi';
        } else {
            $validated['status_pembayaran'] = $event->is_berbayar ? 'menunggu_verifikasi' : 'gratis';
        }

        \App\Models\PesertaEvent::create($validated);

        return back()->with('success', 'Pendaftaran berhasil. Simpan tautan tiket; tiket berbayar dapat diunduh setelah pembayaran diverifikasi admin.')
            ->with('ticket_url', route('event.tiket', $validated['order_id']));
    }

    public function midtransWebhook(\Illuminate\Http\Request $request) {
        $request->validate([
            'order_id' => 'required|string',
            'status_code' => 'required|string',
            'gross_amount' => 'required|string',
            'signature_key' => 'required|string',
            'transaction_status' => 'required|string',
        ]);
        $serverKey = config('midtrans.server_key');
        abort_unless(is_string($serverKey) && $serverKey !== '', 503);
        $hashed = hash("sha512", $request->order_id.$request->status_code.$request->gross_amount.$serverKey);
        
        if (hash_equals($hashed, $request->signature_key)) {
            $peserta = \App\Models\PesertaEvent::where('order_id', $request->order_id)->first();
            
            if ($peserta) {
                if (($request->transaction_status === 'capture' && $request->fraud_status === 'accept') || $request->transaction_status === 'settlement') {
                    $peserta->update(['status_pembayaran' => 'lunas']);
                    // Kirim WA Otomatis
                } elseif ($request->transaction_status == 'cancel' || $request->transaction_status == 'deny' || $request->transaction_status == 'expire') {
                    $peserta->update(['status_pembayaran' => 'ditolak']);
                }
            }
            return response()->json(['status' => 'success']);
        }
        
        return response()->json(['status' => 'error'], 400);
    }

    public function tiketPdf($order_id) {
        $peserta = \App\Models\PesertaEvent::with('event')->where('order_id', $order_id)->firstOrFail();
        
        if ($peserta->status_pembayaran !== 'lunas' && $peserta->status_pembayaran !== 'gratis') {
            return abort(403, 'Tiket belum lunas. Silakan selesaikan pembayaran terlebih dahulu.');
        }

        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('pages.tiket_pdf', compact('peserta'));
        return $pdf->download('Tiket_Event_' . $peserta->order_id . '.pdf');
    }
}
