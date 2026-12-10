<?php

namespace Tests\Feature;

use App\Models\Lapangan;
use App\Models\Pengguna;
use App\Models\Reservasi;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class SportCenterFlowTest extends TestCase
{
    use RefreshDatabase;

    private function createUser(string $role = 'pelanggan', string $email = null): Pengguna
    {
        $user = Pengguna::create([
            'nama'     => $role === 'admin' ? 'Admin Sport' : 'Pelanggan Sport',
            'email'    => $email ?? uniqid($role . '_') . '@smsport.test',
            'no_hp'    => '081234567890',
            'password' => Hash::make('password123'),
        ]);

        $user->role = $role;
        $user->save();

        return $user;
    }

    private function createLapangan(string $status = Lapangan::STATUS_TERSEDIA, int $tarif = 100000): Lapangan
    {
        return Lapangan::create([
            'nama_lapangan'  => 'Lapangan Futsal ' . uniqid(),
            'jenis_lapangan' => 'Futsal',
            'tarif_per_jam'  => $tarif,
            'status'         => $status,
        ]);
    }

    public function test_pelanggan_cannot_access_admin_routes_or_escalate_payment_status(): void
    {
        $pelanggan = $this->createUser('pelanggan');
        $lapangan = $this->createLapangan();

        $reservasi = Reservasi::create([
            'id_pengguna'  => $pelanggan->id_pengguna,
            'id_lapangan'  => $lapangan->id_lapangan,
            'tanggal'      => Carbon::tomorrow('Asia/Jakarta')->toDateString(),
            'jam_mulai'    => '10:00',
            'jam_selesai'  => '12:00',
            'status'       => Reservasi::STATUS_DIKONFIRMASI,
            'status_bayar' => Reservasi::BAYAR_BELUM,
            'total_bayar'  => 200000,
        ]);

        $this->actingAs($pelanggan)->get(route('lapangan.index'))->assertForbidden();
        $this->actingAs($pelanggan)->get(route('laporan.index'))->assertForbidden();
        $this->actingAs($pelanggan)->get(route('reservasi.edit', $reservasi->id_reservasi))->assertForbidden();

        // Pelanggan tidak boleh mengubah status bayar miliknya menjadi Lunas
        $this->actingAs($pelanggan)->put(route('reservasi.update', $reservasi->id_reservasi), [
            'status'       => Reservasi::STATUS_DIKONFIRMASI,
            'status_bayar' => Reservasi::BAYAR_LUNAS,
        ])->assertForbidden();

        $this->assertDatabaseHas('reservasi', [
            'id_reservasi' => $reservasi->id_reservasi,
            'status_bayar' => Reservasi::BAYAR_BELUM,
        ]);
    }

    public function test_pelanggan_can_create_reservation_and_total_is_calculated_accurately(): void
    {
        $pelanggan = $this->createUser('pelanggan');
        $lapangan = $this->createLapangan(Lapangan::STATUS_TERSEDIA, 120000);
        $besok = Carbon::tomorrow('Asia/Jakarta')->toDateString();

        $response = $this->actingAs($pelanggan)->post(route('reservasi.store'), [
            'id_lapangan' => $lapangan->id_lapangan,
            'tanggal'     => $besok,
            'jam_mulai'   => '14:00',
            'jam_selesai' => '16:00',
        ]);

        $response->assertRedirect(route('reservasi.index'));

        $this->assertDatabaseHas('reservasi', [
            'id_pengguna'  => $pelanggan->id_pengguna,
            'id_lapangan'  => $lapangan->id_lapangan,
            'tanggal'      => $besok,
            'jam_mulai'    => '14:00',
            'jam_selesai'  => '16:00',
            'status'       => Reservasi::STATUS_DIKONFIRMASI,
            'status_bayar' => Reservasi::BAYAR_BELUM,
            'total_bayar'  => 240000,
        ]);
    }

    public function test_system_prevents_double_booking_and_allows_adjacent_slots(): void
    {
        $pelanggan1 = $this->createUser('pelanggan');
        $pelanggan2 = $this->createUser('pelanggan');
        $lapangan = $this->createLapangan();
        $besok = Carbon::tomorrow('Asia/Jakarta')->toDateString();

        // Booking pertama 10:00 - 12:00
        $this->actingAs($pelanggan1)->post(route('reservasi.store'), [
            'id_lapangan' => $lapangan->id_lapangan,
            'tanggal'     => $besok,
            'jam_mulai'   => '10:00',
            'jam_selesai' => '12:00',
        ])->assertRedirect(route('reservasi.index'));

        // Booking kedua yang bertabrakan (11:00 - 13:00) harus ditolak
        $this->actingAs($pelanggan2)->post(route('reservasi.store'), [
            'id_lapangan' => $lapangan->id_lapangan,
            'tanggal'     => $besok,
            'jam_mulai'   => '11:00',
            'jam_selesai' => '13:00',
        ])->assertSessionHas('error');

        $this->assertDatabaseCount('reservasi', 1);

        // Booking yang langsung menyambung (12:00 - 14:00) harus diperbolehkan
        $this->actingAs($pelanggan2)->post(route('reservasi.store'), [
            'id_lapangan' => $lapangan->id_lapangan,
            'tanggal'     => $besok,
            'jam_mulai'   => '12:00',
            'jam_selesai' => '14:00',
        ])->assertRedirect(route('reservasi.index'));

        $this->assertDatabaseCount('reservasi', 2);
    }

    public function test_system_rejects_maintenance_field_and_invalid_operating_hours(): void
    {
        $pelanggan = $this->createUser('pelanggan');
        $lapanganMaintenance = $this->createLapangan(Lapangan::STATUS_MAINTENANCE);
        $lapanganAktif = $this->createLapangan(Lapangan::STATUS_TERSEDIA);
        $besok = Carbon::tomorrow('Asia/Jakarta')->toDateString();

        // Lapangan Maintenance harus ditolak
        $this->actingAs($pelanggan)->post(route('reservasi.store'), [
            'id_lapangan' => $lapanganMaintenance->id_lapangan,
            'tanggal'     => $besok,
            'jam_mulai'   => '10:00',
            'jam_selesai' => '11:00',
        ])->assertSessionHas('error');

        // Jam non-bulat (09:30) harus gagal validasi
        $this->actingAs($pelanggan)->post(route('reservasi.store'), [
            'id_lapangan' => $lapanganAktif->id_lapangan,
            'tanggal'     => $besok,
            'jam_mulai'   => '09:30',
            'jam_selesai' => '10:30',
        ])->assertSessionHasErrors('jam_mulai');

        // Jam di luar operasional (07:00) harus gagal validasi
        $this->actingAs($pelanggan)->post(route('reservasi.store'), [
            'id_lapangan' => $lapanganAktif->id_lapangan,
            'tanggal'     => $besok,
            'jam_mulai'   => '07:00',
            'jam_selesai' => '08:00',
        ])->assertSessionHasErrors('jam_mulai');

        $this->assertDatabaseCount('reservasi', 0);
    }

    public function test_cancelled_booking_frees_schedule_and_paid_booking_cannot_be_cancelled(): void
    {
        $pelanggan1 = $this->createUser('pelanggan');
        $pelanggan2 = $this->createUser('pelanggan');
        $admin = $this->createUser('admin');
        $lapangan = $this->createLapangan();
        $besok = Carbon::tomorrow('Asia/Jakarta')->toDateString();

        // Buat reservasi
        $this->actingAs($pelanggan1)->post(route('reservasi.store'), [
            'id_lapangan' => $lapangan->id_lapangan,
            'tanggal'     => $besok,
            'jam_mulai'   => '18:00',
            'jam_selesai' => '19:00',
        ]);

        $reservasi = Reservasi::first();

        // Pelanggan membatalkan pesanan yang belum dibayar
        $this->actingAs($pelanggan1)
            ->put(route('reservasi.cancel', $reservasi->id_reservasi))
            ->assertSessionHas('success');

        $this->assertDatabaseHas('reservasi', [
            'id_reservasi' => $reservasi->id_reservasi,
            'status'       => Reservasi::STATUS_DIBATALKAN,
            'status_bayar' => Reservasi::BAYAR_DIBATALKAN,
        ]);

        // Pelanggan lain bisa memesan slot yang sama setelah dibatalkan
        $this->actingAs($pelanggan2)->post(route('reservasi.store'), [
            'id_lapangan' => $lapangan->id_lapangan,
            'tanggal'     => $besok,
            'jam_mulai'   => '18:00',
            'jam_selesai' => '19:00',
        ])->assertRedirect(route('reservasi.index'));

        $reservasiBaru = Reservasi::orderByDesc('id_reservasi')->first();

        // Admin menandai lunas
        $this->actingAs($admin)->put(route('reservasi.update', $reservasiBaru->id_reservasi), [
            'status'       => Reservasi::STATUS_SELESAI,
            'status_bayar' => Reservasi::BAYAR_LUNAS,
        ])->assertRedirect(route('reservasi.index'));

        // Reservasi lunas tidak bisa dibatalkan
        $this->actingAs($pelanggan2)
            ->put(route('reservasi.cancel', $reservasiBaru->id_reservasi))
            ->assertSessionHas('error');
    }

    public function test_admin_revenue_report_excludes_cancelled_reservations_and_renders_kwitansi(): void
    {
        $admin = $this->createUser('admin');
        $pelanggan = $this->createUser('pelanggan');
        $lapangan = $this->createLapangan(Lapangan::STATUS_TERSEDIA, 150000);
        $hariIni = Carbon::today('Asia/Jakarta')->toDateString();

        // 1 transaksi lunas (150.000)
        $lunas = Reservasi::create([
            'id_pengguna'  => $pelanggan->id_pengguna,
            'id_lapangan'  => $lapangan->id_lapangan,
            'tanggal'      => $hariIni,
            'jam_mulai'    => '09:00',
            'jam_selesai'  => '10:00',
            'status'       => Reservasi::STATUS_SELESAI,
            'status_bayar' => Reservasi::BAYAR_LUNAS,
            'total_bayar'  => 150000,
        ]);

        // 1 transaksi dibatalkan (tidak boleh masuk pendapatan maupun total aktif)
        Reservasi::create([
            'id_pengguna'  => $pelanggan->id_pengguna,
            'id_lapangan'  => $lapangan->id_lapangan,
            'tanggal'      => $hariIni,
            'jam_mulai'    => '10:00',
            'jam_selesai'  => '12:00',
            'status'       => Reservasi::STATUS_DIBATALKAN,
            'status_bayar' => Reservasi::BAYAR_DIBATALKAN,
            'total_bayar'  => 300000,
        ]);

        $response = $this->actingAs($admin)->get(route('laporan.index', [
            'tgl_mulai'   => $hariIni,
            'tgl_selesai' => $hariIni,
        ]));

        $response->assertOk()
            ->assertViewHas('totalPendapatan', 150000)
            ->assertViewHas('totalTransaksi', 1);

        $this->actingAs($admin)
            ->get(route('laporan.kwitansi', $lunas->id_reservasi))
            ->assertOk()
            ->assertSee('SM SPORT CENTER');
    }

    public function test_user_can_update_profile_and_password(): void
    {
        $user = $this->createUser('pelanggan');

        $this->actingAs($user)->put(route('profile.update'), [
            'nama'                  => 'Nama Baru',
            'email'                 => $user->email,
            'no_hp'                 => '089999888777',
            'password_lama'         => 'password123',
            'password_baru'         => 'passwordbaru123',
            'password_baru_confirmation' => 'passwordbaru123',
        ])->assertSessionHas('success');

        $user->refresh();
        $this->assertEquals('Nama Baru', $user->nama);
        $this->assertEquals('089999888777', $user->no_hp);
        $this->assertTrue(Hash::check('passwordbaru123', $user->password));
    }
}