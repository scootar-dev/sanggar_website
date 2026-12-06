<?php

namespace App\Http\Controllers;

use App\Models\{Tarian, JadwalLatihan, PendaftaranTari, Kehadiran};
use App\Services\BookingService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PenjadwalanController extends Controller
{
    public function index()
    {
        app(\App\Services\RoutineEnrollmentService::class)->sync(Auth::user());
        $pendaftaran = PendaftaranTari::with(['tarian', 'jadwal'])->where('user_id', Auth::id())
            ->whereIn('status', ['aktif', 'pending'])->orderByDesc('created_at')->get();
        $tarianTersedia = Tarian::where('aktif', true)->orderBy('urutan')->get();
        $jadwalLatihan = JadwalLatihan::where('aktif', true)->orderBy('urutan')->get();
        return view('pages.penjadwalan', compact('pendaftaran', 'tarianTersedia', 'jadwalLatihan'));
    }

    public function daftar(Request $request, BookingService $booking)
    {
        $data = $request->validate([
            'tarian_id' => 'required|exists:tarian,id',
            'tanggal_latihan' => 'required|date|after_or_equal:today',
            'jam_latihan' => 'required|date_format:H:i',
            'catatan' => 'nullable|string|max:500',
        ]);
        $session = $booking->book($request->user(), $data);
        return back()->with('success', $session->status === 'pending'
            ? 'Booking terkirim. Menunggu konfirmasi admin.' : 'Pendaftaran sesi latihan berhasil.');
    }

    public function batalkan($id)
    {
        abort_if(PendaftaranTari::where('user_id', Auth::id())->findOrFail($id)->rutin_key !== null, 422, 'Batalkan program rutin melalui menu Program Latihan Rutin.');
        PendaftaranTari::where('user_id', Auth::id())->findOrFail($id)->update(['status' => 'nonaktif']);
        return back()->with('success', 'Pendaftaran berhasil dibatalkan.');
    }

    public function riwayatKehadiran()
    {
        $kehadiran = Kehadiran::with(['jadwal', 'tarian'])->where('user_id', Auth::id())
            ->orderByDesc('tanggal')->paginate(20);
        return view('pages.riwayat_kehadiran', compact('kehadiran'));
    }

    public function daftarRutin(Request $request)
    {
        abort_unless($request->user()->tipe_anggota === 'anggota_tetap', 403);
        $data = $request->validate(['tarian_id' => ['required', \Illuminate\Validation\Rule::exists('tarian', 'id')->where('aktif', true)]]);
        \Illuminate\Support\Facades\DB::transaction(function () use ($request, $data) {
            $user = \App\Models\User::whereKey($request->user()->id)->lockForUpdate()->firstOrFail();
            if (!$user->rutin_sejak) {
                $user->update(['rutin_sejak' => now(), 'rutin_tarian_id' => $data['tarian_id']]);
            }
        });
        app(\App\Services\RoutineEnrollmentService::class)->sync($request->user()->fresh());
        return back()->with('success', 'Program rutin aktif. Anda otomatis mengikuti seluruh jadwal rutin setiap minggu.');
    }

    public function batalkanRutin(Request $request)
    {
        \Illuminate\Support\Facades\DB::transaction(function () use ($request) {
            $user = \App\Models\User::whereKey($request->user()->id)->lockForUpdate()->firstOrFail();
            $user->update(['rutin_sejak' => null, 'rutin_tarian_id' => null]);
            PendaftaranTari::where('user_id', $user->id)->whereNotNull('rutin_key')
                ->whereDate('tanggal_latihan', '>=', today())
                ->whereNotIn('id', Kehadiran::select('pendaftaran_tari_id')->whereNotNull('pendaftaran_tari_id'))
                ->update(['status' => 'nonaktif']);
        });
        return back()->with('success', 'Program rutin dibatalkan. Riwayat kehadiran tetap tersimpan.');
    }
}
