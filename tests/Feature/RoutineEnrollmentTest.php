<?php

namespace Tests\Feature;

use App\Models\{User, JadwalLatihan, PendaftaranTari};
use App\Services\RoutineEnrollmentService;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Foundation\Testing\TestCase;

class RoutineEnrollmentTest extends TestCase
{
    public function test_routine_creates_all_weekly_schedules_without_duplicates_and_stops_after_cancellation(): void
    {
        $this->travelTo(now()->startOfWeek()->setTime(9, 0));
        Schema::create('users', function (Blueprint $table) {
            $table->id(); $table->string('tipe_anggota'); $table->timestamp('rutin_sejak')->nullable();
            $table->unsignedBigInteger('rutin_tarian_id')->nullable(); $table->timestamps();
        });
        Schema::create('jadwal_latihan', function (Blueprint $table) {
            $table->id(); $table->string('hari'); $table->string('jam_mulai'); $table->string('kelas');
            $table->boolean('aktif'); $table->timestamps();
        });
        Schema::create('pendaftaran_tari', function (Blueprint $table) {
            $table->id(); $table->unsignedBigInteger('user_id'); $table->unsignedBigInteger('tarian_id');
            $table->unsignedBigInteger('jadwal_id'); $table->date('tanggal_latihan'); $table->string('jam_latihan');
            $table->string('status'); $table->timestamp('tanggal_daftar'); $table->string('catatan');
            $table->string('rutin_key')->nullable()->unique(); $table->timestamps();
        });
        Schema::create('kehadiran', function (Blueprint $table) {
            $table->id(); $table->unsignedBigInteger('pendaftaran_tari_id')->nullable();
        });
        $user = User::create(['tipe_anggota' => 'anggota_tetap', 'rutin_sejak' => now(), 'rutin_tarian_id' => 1]);
        foreach (['Jumat', 'Minggu'] as $day) {
            JadwalLatihan::create(['hari' => $day, 'jam_mulai' => '14:00', 'kelas' => 'Rutin', 'aktif' => true]);
        }
        $service = app(RoutineEnrollmentService::class);
        $service->sync($user);
        $service->sync($user);
        self::assertSame(4, PendaftaranTari::where('status', 'aktif')->count());
        JadwalLatihan::where('hari', 'Jumat')->update(['aktif' => false]);
        $service->sync($user);
        self::assertSame(2, PendaftaranTari::where('status', 'aktif')->count());
        $user->update(['rutin_sejak' => null]);
        $this->travel(14)->days();
        $service->sync($user);
        self::assertSame(4, PendaftaranTari::count());
    }
}
