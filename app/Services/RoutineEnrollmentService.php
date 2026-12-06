<?php

namespace App\Services;

use App\Models\{User, JadwalLatihan, PendaftaranTari};
use Illuminate\Support\Facades\DB;

class RoutineEnrollmentService
{
    public function sync(User $user): void
    {
        if ($user->tipe_anggota !== 'anggota_tetap' || !$user->rutin_sejak || !$user->rutin_tarian_id) {
            return;
        }
        DB::transaction(function () use ($user) {
            $user = User::whereKey($user->id)->lockForUpdate()->firstOrFail();
            if (!$user->rutin_sejak) return;
            $days = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
            $schedules = JadwalLatihan::where('aktif', true)->get();
            $keys = [];
            for ($i = 0; $i < 14; $i++) {
                $date = now()->startOfDay()->addDays($i);
                foreach ($schedules->where('hari', $days[$date->dayOfWeek]) as $schedule) {
                    $start = $date->copy()->setTimeFromTimeString($schedule->jam_mulai);
                    if ($start->lt($user->rutin_sejak)) continue;
                    $key = $user->id.':'.$schedule->id.':'.$date->toDateString();
                    $keys[] = $key;
                    $session = PendaftaranTari::firstOrCreate(['rutin_key' => $key], [
                        'user_id' => $user->id, 'tarian_id' => $user->rutin_tarian_id,
                        'jadwal_id' => $schedule->id, 'tanggal_latihan' => $date->toDateString(),
                        'jam_latihan' => $schedule->jam_mulai, 'status' => 'aktif',
                        'tanggal_daftar' => now(), 'catatan' => 'Latihan Rutin — '.$schedule->kelas,
                    ]);
                    if ($start->gte(now()) && !\App\Models\Kehadiran::where('pendaftaran_tari_id', $session->id)->exists()) {
                        $session->update(['status' => 'aktif', 'jam_latihan' => $schedule->jam_mulai,
                            'tarian_id' => $user->rutin_tarian_id, 'catatan' => 'Latihan Rutin — '.$schedule->kelas]);
                    }
                }
            }
            PendaftaranTari::where('user_id', $user->id)->whereNotNull('rutin_key')
                ->whereDate('tanggal_latihan', '>=', today())->whereNotIn('rutin_key', $keys)
                ->whereNotIn('id', \App\Models\Kehadiran::select('pendaftaran_tari_id')->whereNotNull('pendaftaran_tari_id'))
                ->update(['status' => 'nonaktif']);
        });
    }
}
