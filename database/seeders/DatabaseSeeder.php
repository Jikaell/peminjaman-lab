<?php

namespace Database\Seeders;

use App\Models\Alat;
use App\Models\Kategori;
use App\Models\Lab;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // === USERS ===
        $admin = User::create([
            'name' => 'Admin Lab',
            'email' => 'admin@lab.test',
            'password' => Hash::make('password'),
            'role' => 'admin',
            'nims' => '8020230001',
        ]);

        $laboran = User::create([
            'name' => 'Laboran Kimia',
            'email' => 'laboran@lab.test',
            'password' => Hash::make('password'),
            'role' => 'laboran',
            'nims' => '8020230002',
        ]);

        User::create([
            'name' => 'Mahasiswa 1',
            'email' => 'mahasiswa1@lab.test',
            'password' => Hash::make('password'),
            'role' => 'peminjam',
            'nims' => '8020230010',
        ]);

        User::create([
            'name' => 'Mahasiswa 2',
            'email' => 'mahasiswa2@lab.test',
            'password' => Hash::make('password'),
            'role' => 'peminjam',
            'nims' => '8020230011',
        ]);

        // === LABS ===
        $labKimia = Lab::create(['nama' => 'Lab Kimia', 'lokasi' => 'Gedung A Lantai 2', 'aktif' => true]);
        $labFisika = Lab::create(['nama' => 'Lab Fisika', 'lokasi' => 'Gedung B Lantai 1', 'aktif' => true]);
        $labKomputer = Lab::create(['nama' => 'Lab Komputer', 'lokasi' => 'Gedung C Lantai 3', 'aktif' => true]);

        // === KATEGORI ===
        $katKimia = Kategori::create(['nama' => 'Kimia', 'lab_id' => $labKimia->id]);
        $katFisika = Kategori::create(['nama' => 'Fisika', 'lab_id' => $labFisika->id]);
        $katElektronika = Kategori::create(['nama' => 'Elektronika', 'lab_id' => $labKomputer->id]);

        // === ALAT ===
        Alat::create(['nama' => 'Tabung Reaksi', 'kode' => 'ALK-001', 'lab_id' => $labKimia->id, 'kategori_id' => $katKimia->id, 'stok_total' => 100, 'stok_tersedia' => 100, 'stok_rusak' => 0]);
        Alat::create(['nama' => 'Pipet', 'kode' => 'ALK-002', 'lab_id' => $labKimia->id, 'kategori_id' => $katKimia->id, 'stok_total' => 50, 'stok_tersedia' => 50, 'stok_rusak' => 0]);
        Alat::create(['nama' => 'Gelas Ukur', 'kode' => 'ALK-003', 'lab_id' => $labKimia->id, 'kategori_id' => $katKimia->id, 'stok_total' => 30, 'stok_tersedia' => 30, 'stok_rusak' => 0]);
        Alat::create(['nama' => 'Osiloskop', 'kode' => 'FIS-001', 'lab_id' => $labFisika->id, 'kategori_id' => $katFisika->id, 'stok_total' => 10, 'stok_tersedia' => 10, 'stok_rusak' => 0]);
        Alat::create(['nama' => 'Multimeter', 'kode' => 'FIS-002', 'lab_id' => $labFisika->id, 'kategori_id' => $katFisika->id, 'stok_total' => 15, 'stok_tersedia' => 15, 'stok_rusak' => 0]);
        Alat::create(['nama' => 'PC Laptop', 'kode' => 'KMP-001', 'lab_id' => $labKomputer->id, 'kategori_id' => $katElektronika->id, 'stok_total' => 20, 'stok_tersedia' => 20, 'stok_rusak' => 0]);
        Alat::create(['nama' => 'Jaringan Kabel', 'kode' => 'KMP-002', 'lab_id' => $labKomputer->id, 'kategori_id' => $katElektronika->id, 'stok_total' => 5, 'stok_tersedia' => 5, 'stok_rusak' => 0]);

        // === JADWAL LAB ===
        $tomorrow = now()->addDay();
        \App\Models\JadwalLab::create(['lab_id' => $labKimia->id, 'tanggal' => $tomorrow->format('Y-m-d'), 'jam_mulai' => '08:00:00', 'jam_selesai' => '12:00:00', 'kegiatan' => 'Kuliah Praktikum Kimia']);
        \App\Models\JadwalLab::create(['lab_id' => $labFisika->id, 'tanggal' => $tomorrow->format('Y-m-d'), 'jam_mulai' => '08:00:00', 'jam_selesai' => '10:00:00', 'kegiatan' => 'Kuliah Praktikum Fisika']);
        \App\Models\JadwalLab::create(['lab_id' => $labKomputer->id, 'tanggal' => $tomorrow->format('Y-m-d'), 'jam_mulai' => '10:00:00', 'jam_selesai' => '14:00:00', 'kegiatan' => 'Kuliah Praktikum Pemrograman']);
    }
}
