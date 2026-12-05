<?php

namespace App\Http\Controllers;

use App\Models\Pengunjung;
use Illuminate\Http\Request;

class TamuController extends Controller
{
    public function index()
    {
        return view('pages.tamu.index');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama'     => 'required|string|max:255',
            'no_hp'    => 'required|string|max:20',
            'instansi' => 'nullable|string|max:255',
            'tujuan'   => 'required|string|max:500',
            'tanggal_masuk' => ['nullable', 'date_format:Y-m-d'],
            'tanggal_keluar' => ['nullable', 'date_format:Y-m-d', ...($request->filled('tanggal_masuk') ? ['after_or_equal:tanggal_masuk'] : [])],
        ], [
            'nama.required'   => 'Nama wajib diisi.',
            'no_hp.required'  => 'Nomor HP wajib diisi.',
            'tujuan.required' => 'Tujuan kunjungan wajib diisi.',
            'tanggal_masuk.date_format' => 'Tanggal masuk harus berupa tanggal yang valid.',
            'tanggal_keluar.date_format' => 'Tanggal keluar harus berupa tanggal yang valid.',
            'tanggal_keluar.after_or_equal' => 'Tanggal keluar tidak boleh sebelum tanggal masuk.',
        ]);

        Pengunjung::create([
            'nama'     => $request->nama,
            'no_hp'    => $request->no_hp,
            'instansi' => $request->instansi,
            'tujuan'   => $request->tujuan,
            'tanggal'  => now()->toDateString(),
            'jam'      => now()->toTimeString(),
            'tanggal_masuk' => $request->input('tanggal_masuk'),
            'tanggal_keluar' => $request->input('tanggal_keluar'),
        ]);

        return back()->with('success', 'Data kunjungan Anda telah berhasil dicatat. Terima kasih!');
    }
}
