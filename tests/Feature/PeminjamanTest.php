<?php

namespace Tests\Feature;

use App\Models\Alat;
use App\Models\Lab;
use App\Models\Peminjaman;
use App\Models\User;
use App\Services\PeminjamanService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PeminjamanTest extends TestCase
{
    use RefreshDatabase;

    private function buatUser(string $role = 'peminjam'): User
    {
        return User::create([
            'name' => 'Test User',
            'email' => 'test' . uniqid() . '@test.com',
            'password' => 'password',
            'role' => $role,
        ]);
    }

    private function buatLabDgnAlat(): Lab
    {
        $lab = Lab::create(['nama' => 'Lab Test', 'aktif' => true]);
        $kat = \App\Models\Kategori::create(['nama' => 'Kategori Test', 'lab_id' => $lab->id]);
        Alat::create([
            'nama' => 'Alat Test', 'kode' => 'TEST-001',
            'lab_id' => $lab->id, 'kategori_id' => $kat->id,
            'stok_total' => 10, 'stok_tersedia' => 10,
        ]);
        return $lab;
    }

    public function test_peminjaman_ditolak_bila_stok_habis(): void
    {
        $lab = $this->buatLabDgnAlat();
        $alat = Alat::first();
        $alat->update(['stok_tersedia' => 0]);
        $user = $this->buatUser();
        $service = app(PeminjamanService::class);

        $this->expectException(\Exception::class);
        $this->expectExceptionMessage('tidak mencukupi');
        $service->buatPeminjaman($user, [
            'lab_id' => $lab->id,
            'tgl_pinjam' => now()->addDays(1)->format('Y-m-d'),
            'tgl_kembali' => now()->addDays(3)->format('Y-m-d'),
        ], [['alat_id' => $alat->id, 'jumlah' => 1]]);
    }

    public function test_peminjaman_ditolak_bila_melebihi_3_aktif(): void
    {
        $lab = $this->buatLabDgnAlat();
        $user = $this->buatUser();
        $alat = Alat::first();

        for ($i = 0; $i < 3; $i++) {
            Peminjaman::create([
                'kode' => 'TEST-' . $i,
                'user_id' => $user->id,
                'lab_id' => $lab->id,
                'tgl_pinjam' => now()->addDays($i + 1)->format('Y-m-d'),
                'tgl_kembali' => now()->addDays($i + 3)->format('Y-m-d'),
                'status' => 'pending',
            ]);
        }

        $service = app(PeminjamanService::class);
        $this->expectException(\Exception::class);
        $this->expectExceptionMessage('Maksimal 3 peminjaman aktif');
        $service->buatPeminjaman($user, [
            'lab_id' => $lab->id,
            'tgl_pinjam' => now()->addDays(5)->format('Y-m-d'),
            'tgl_kembali' => now()->addDays(7)->format('Y-m-d'),
        ], [['alat_id' => $alat->id, 'jumlah' => 1]]);
    }

    public function test_serah_terima_mengurangi_stok_dalam_transaksi(): void
    {
        $lab = $this->buatLabDgnAlat();
        $alat = Alat::first();
        $user = $this->buatUser();
        $laboran = $this->buatUser('laboran');

        $service = app(PeminjamanService::class);
        $peminjaman = $service->buatPeminjaman($user, [
            'lab_id' => $lab->id,
            'tgl_pinjam' => now()->addDays(1)->format('Y-m-d'),
            'tgl_kembali' => now()->addDays(3)->format('Y-m-d'),
        ], [['alat_id' => $alat->id, 'jumlah' => 5]]);

        $service->setujuiPeminjaman($peminjaman, $laboran);
        $service->serahTerima($peminjaman, $laboran);

        $this->assertDatabaseHas('alat', [
            'id' => $alat->id,
            'stok_tersedia' => 5,
        ]);
        $this->assertDatabaseHas('peminjaman', [
            'id' => $peminjaman->id,
            'status' => 'dipinjam',
        ]);
    }

    public function test_peminjaman_terlambat_memblokir_pengajuan_baru(): void
    {
        $lab = $this->buatLabDgnAlat();
        $user = $this->buatUser();
        $alat = Alat::first();

        Peminjaman::create([
            'kode' => 'OVERDUE-1',
            'user_id' => $user->id,
            'lab_id' => $lab->id,
            'tgl_pinjam' => now()->subDays(10)->format('Y-m-d'),
            'tgl_kembali' => now()->subDays(5)->format('Y-m-d'),
            'status' => 'terlambat',
        ]);

        $service = app(PeminjamanService::class);
        $this->expectException(\Exception::class);
        $this->expectExceptionMessage('peminjaman terlambat');
        $service->buatPeminjaman($user, [
            'lab_id' => $lab->id,
            'tgl_pinjam' => now()->addDays(1)->format('Y-m-d'),
            'tgl_kembali' => now()->addDays(3)->format('Y-m-d'),
        ], [['alat_id' => $alat->id, 'jumlah' => 1]]);
    }

    public function test_status_log_tercipta_setiap_transisi(): void
    {
        $lab = $this->buatLabDgnAlat();
        $user = $this->buatUser();
        $laboran = $this->buatUser('laboran');

        $service = app(PeminjamanService::class);
        $peminjaman = $service->buatPeminjaman($user, [
            'lab_id' => $lab->id,
            'tgl_pinjam' => now()->addDays(1)->format('Y-m-d'),
            'tgl_kembali' => now()->addDays(3)->format('Y-m-d'),
        ], [['alat_id' => Alat::first()->id, 'jumlah' => 2]]);

        $service->setujuiPeminjaman($peminjaman, $laboran);
        $service->serahTerima($peminjaman, $laboran);

        $this->assertDatabaseCount('status_log', 3);
    }

    public function test_pengembalian_menambah_stok_baik(): void
    {
        $lab = $this->buatLabDgnAlat();
        $alat = Alat::first();
        $user = $this->buatUser();
        $laboran = $this->buatUser('laboran');

        $service = app(PeminjamanService::class);
        $peminjaman = $service->buatPeminjaman($user, [
            'lab_id' => $lab->id,
            'tgl_pinjam' => now()->addDays(1)->format('Y-m-d'),
            'tgl_kembali' => now()->addDays(3)->format('Y-m-d'),
        ], [['alat_id' => $alat->id, 'jumlah' => 5]]);

        $service->setujuiPeminjaman($peminjaman, $laboran);
        $service->serahTerima($peminjaman, $laboran);

        $stokSebelum = $alat->fresh()->stok_tersedia;
        $service->kembalikan($peminjaman, $laboran, [
            $alat->id => ['jumlah_kembali' => 5, 'kondisi_kembali' => 'baik'],
        ]);

        $this->assertEquals($stokSebelum + 5, $alat->fresh()->stok_tersedia);
        $this->assertDatabaseHas('peminjaman', [
            'id' => $peminjaman->id,
            'status' => 'selesai',
        ]);
    }
}
