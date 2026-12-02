<?php

namespace Tests\Feature;

use App\Models\{Event, Kehadiran, Tarian, UjianPendaftaran, User};
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ReportedBugsFixTest extends TestCase
{
    public function test_member_can_upload_and_save_profile_photo(): void
    {
        Storage::fake('public');

        $user = User::factory()->create([
            'role' => 'anggota',
            'tipe_anggota' => 'anggota_tetap',
            'foto' => null,
        ]);

        $file = UploadedFile::fake()->image('avatar.jpg', 400, 400)->size(3000);

        $response = $this->actingAs($user)->post(route('member.profile.update'), [
            'name'   => $user->name,
            'email'  => $user->email,
            'no_hp'  => '081234567890',
            'alamat' => 'Indramayu',
            'foto'   => $file,
        ]);

        $response->assertRedirect()->assertSessionHas('success');

        $fresh = $user->fresh();
        $this->assertNotNull($fresh->foto);
        Storage::disk('public')->assertExists($fresh->foto);
    }

    public function test_admin_can_update_member_profile_photo(): void
    {
        Storage::fake('public');

        $admin = User::factory()->create(['role' => 'admin']);
        $member = User::factory()->create(['role' => 'anggota', 'tipe_anggota' => 'anggota_tetap']);

        $file = UploadedFile::fake()->image('member.png', 300, 300)->size(2500);

        $response = $this->actingAs($admin)->put(route('admin.anggota.update', $member->id), [
            'name'         => $member->name,
            'email'        => $member->email,
            'status'       => 'aktif',
            'tipe_anggota' => 'anggota_tetap',
            'foto'         => $file,
        ]);

        $response->assertRedirect(route('admin.anggota.index'))->assertSessionHas('success');

        $fresh = $member->fresh();
        $this->assertNotNull($fresh->foto);
        Storage::disk('public')->assertExists($fresh->foto);
    }

    public function test_midhang_sore_speaker_submission_works_with_photo_and_long_urls(): void
    {
        Storage::fake('public');

        $longQuery = str_repeat('a', 300);
        $file = UploadedFile::fake()->image('pemateri.jpg', 500, 500)->size(3500);

        $response = $this->post(route('event.ajukan'), [
            'nama_pengaju'      => 'Sanggar Tamu',
            'foto_pengaju'      => $file,
            'no_hp_pengaju'     => '081234567890',
            'nama'              => 'Workshop Tari Topeng Kelana',
            'portofolio_link'   => 'drive.google.com/drive/folders/' . $longQuery,
            'sinopsis_link'     => 'https://docs.google.com/document/d/' . $longQuery,
            'catatan_pengaju'   => 'Butuh sound system',
            'bulan_pelaksanaan' => 'Juli',
        ]);

        $response->assertRedirect()->assertSessionHas('success')->assertSessionHasNoErrors();

        $event = Event::where('nama', 'Workshop Tari Topeng Kelana')->first();
        $this->assertNotNull($event);
        $this->assertSame('pending_approval', $event->status);
        $this->assertSame('midhang_sore', $event->kategori);
        $this->assertStringStartsWith('https://drive.google.com/', $event->portofolio_link);
        Storage::disk('public')->assertExists($event->foto_pengaju);
    }

    public function test_admin_can_access_ujian_midhang_sore_menu_and_event_participants(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $event = Event::create([
            'nama'     => 'Midhang Sore Desember',
            'lokasi'   => 'Sanggar Mulya Bhakti',
            'tanggal'  => now()->addWeeks(2)->toDateString(),
            'kategori' => 'midhang_sore',
            'level'    => 'Lokal',
            'status'   => 'akan_datang',
        ]);

        $this->actingAs($admin)
            ->get(route('admin.ujian.list'))
            ->assertOk()
            ->assertSee('Midhang Sore Desember')
            ->assertSee(route('admin.ujian.index', $event->id), false);

        $this->actingAs($admin)
            ->get(route('admin.ujian.index', $event->id))
            ->assertOk()
            ->assertSee('Peserta Ujian: Midhang Sore Desember');
    }

    public function test_permanent_member_has_ujian_menu_and_page_while_guest_is_redirected(): void
    {
        $member = User::factory()->create(['role' => 'anggota', 'tipe_anggota' => 'anggota_tetap']);
        $guest = User::factory()->create(['role' => 'anggota', 'tipe_anggota' => 'pengunjung']);

        $event = Event::create([
            'nama'     => 'Midhang Sore Ujian Kenaikan',
            'lokasi'   => 'Sanggar Mulya Bhakti',
            'tanggal'  => now()->addWeek()->toDateString(),
            'kategori' => 'midhang_sore',
            'level'    => 'Lokal',
            'status'   => 'akan_datang',
        ]);

        $tarian = Tarian::create([
            'nama'           => 'Tari Kelana',
            'asal'           => 'Indramayu',
            'kategori'       => 'sakral',
            'jenis_kegiatan' => 'tari',
            'deskripsi'      => 'Deskripsi tarian',
            'aktif'          => true,
        ]);

        $this->actingAs($member)
            ->get(route('dashboard'))
            ->assertOk()
            ->assertSee(route('ujian.index'), false)
            ->assertSee('Ujian Midhang Sore');

        $this->actingAs($member)
            ->get(route('ujian.index'))
            ->assertOk()
            ->assertSee('Midhang Sore Ujian Kenaikan')
            ->assertSee('Tari Kelana');

        $this->actingAs($guest)
            ->get(route('ujian.index'))
            ->assertRedirect(route('dashboard'));
    }

    public function test_admin_dashboard_links_do_not_point_to_post_only_or_broken_hash_routes(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $this->actingAs($admin)
            ->get(route('admin.dashboard'))
            ->assertOk()
            ->assertDontSee('href="' . route('admin.event.index') . '#midhang"', false)
            ->assertSee('href="' . route('admin.ujian.list') . '"', false)
            ->assertSee('href="' . route('admin.kehadiran.index') . '#manual"', false);

        $this->actingAs($admin)
            ->get('/admin/kehadiran/input')
            ->assertRedirect(route('admin.kehadiran.index') . '#manual');
    }
}
