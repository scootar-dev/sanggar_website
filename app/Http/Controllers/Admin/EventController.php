<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Event;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class EventController extends Controller
{
    public function index()
    {
        Event::autoUpdateStatus();

        $events = Event::where('status', '!=', 'pending_approval')->orderByDesc('tanggal')->paginate(15);
        $pendingEvents = Event::where('status', 'pending_approval')->orderByDesc('created_at')->get();
        return view('admin.event.index', compact('events', 'pendingEvents'));
    }

    public function create()
    {
        $event = new Event;
        $mode  = 'create';
        $tarianList = \App\Models\Tarian::orderBy('nama')->get();
        return view('admin.event.form', compact('event', 'mode', 'tarianList'));
    }

    public function store(Request $request)
    {
        $data = $this->validateEvent($request);
        if ($data['status'] === 'akan_datang' && \Carbon\Carbon::parse($data['tanggal'])->lt(now()->startOfDay())) {
            $data['status'] = 'selesai';
        }
        $data['unggulan'] = $request->has('unggulan');
        $data['is_berbayar'] = $request->has('is_berbayar');
        if (!$data['is_berbayar']) $data['harga_tiket'] = null;
        $data = $this->handleFoto($request, $data);
        $data['penghargaan'] = $this->parsePenghargaan($request);
        Event::create($data);
        return redirect()->route('admin.event.index')->with('success', 'Event berhasil ditambahkan!');
    }

    public function edit($id)
    {
        $event = Event::findOrFail($id);
        $mode  = 'edit';
        $tarianList = \App\Models\Tarian::orderBy('nama')->get();
        return view('admin.event.form', compact('event', 'mode', 'tarianList'));
    }

    public function update(Request $request, $id)
    {
        $event = Event::findOrFail($id);
        $data  = $this->validateEvent($request);
        if ($data['status'] === 'akan_datang' && \Carbon\Carbon::parse($data['tanggal'])->lt(now()->startOfDay())) {
            $data['status'] = 'selesai';
        }
        $data['unggulan'] = $request->has('unggulan');
        $data['is_berbayar'] = $request->has('is_berbayar');
        if (!$data['is_berbayar']) $data['harga_tiket'] = null;
        $data  = $this->handleFoto($request, $data, $event);
        $data['penghargaan'] = $this->parsePenghargaan($request);
        $event->update($data);
        return redirect()->route('admin.event.index')->with('success', 'Event berhasil diperbarui!');
    }

    public function destroy($id)
    {
        $event = Event::findOrFail($id);
        if ($event->foto) Storage::disk('public')->delete($event->foto);
        $event->delete();
        return redirect()->route('admin.event.index')->with('success', 'Event berhasil dihapus.');
    }

    public function approve($id)
    {
        $event = Event::findOrFail($id);
        $newStatus = $event->tanggal->lt(now()->startOfDay()) ? 'selesai' : 'akan_datang';
        $event->update(['status' => $newStatus]);
        
        $waText = urlencode("Halo Kak {$event->nama_pengaju}, kami dari Sanggar Mulya Bhakti ingin mengabarkan bahwa pengajuan workshop/event Anda ({$event->nama}) telah kami setujui! Saat ini event tersebut sudah resmi tayang di website kami. Mari kita diskusikan teknis selanjutnya...");
        $waLink = "https://wa.me/" . preg_replace('/^0/', '62', preg_replace('/[^0-9]/', '', $event->no_hp_pengaju)) . "?text={$waText}";

        return redirect()->route('admin.event.index')
            ->with('wa_link', $waLink)
            ->with('wa_name', $event->nama_pengaju)
            ->with('success', 'Event berhasil disetujui dan ditayangkan!');
    }

    private function validateEvent(Request $request): array
    {
        $data = $request->validate([
            'nama'            => 'required|string|max:255',
            'lokasi'          => 'required|string|max:255',
            'tanggal'         => 'required|date',
            'kategori'        => 'required|string',
            'level'           => 'required|in:Internasional,Nasional,Lokal',
            'hasil'           => 'nullable|string|max:255',
            'deskripsi'       => 'nullable|string',
            'jumlah_penonton' => 'nullable|integer',
            'unggulan'        => 'nullable|boolean',
            'is_berbayar'     => 'nullable|boolean',
            'harga_tiket'     => 'nullable|integer|min:0',
            'status'          => 'required|in:akan_datang,selesai',
            'foto'            => 'nullable|image|max:5120',
            'tarian_ujian_ids' => 'nullable|array',
            'tarian_ujian_ids.*' => 'integer|distinct|exists:tarian,id',
        ]);
        $data['tarian_ujian_ids'] = $data['kategori'] === 'midhang_sore'
            ? array_map('intval', $data['tarian_ujian_ids'] ?? []) : [];
        return $data;
    }

    private function handleFoto(Request $request, array $data, ?Event $event = null): array
    {
        if ($request->hasFile('foto')) {
            if ($event?->foto) Storage::disk('public')->delete($event->foto);
            $data['foto'] = $request->file('foto')->store('events', 'public');
        }
        return $data;
    }

    private function parsePenghargaan(Request $request): array
    {
        $raw = $request->input('penghargaan', '');
        if (is_array($raw)) return array_filter($raw);
        return array_filter(array_map('trim', explode("\n", $raw)));
    }
}
