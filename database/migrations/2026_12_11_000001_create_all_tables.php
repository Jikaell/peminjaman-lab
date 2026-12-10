<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('email')->unique();
            $table->timestamp('email_verified_at')->nullable();
            $table->string('password');
            $table->enum('role', ['peminjam', 'laboran', 'admin'])->default('peminjam');
            $table->string('nims')->nullable();
            $table->rememberToken();
            $table->timestamps();
        });

        Schema::create('labs', function (Blueprint $table) {
            $table->id();
            $table->string('nama');
            $table->string('lokasi')->nullable();
            $table->text('deskripsi')->nullable();
            $table->boolean('aktif')->default(true);
            $table->timestamps();
        });

        Schema::create('kategori', function (Blueprint $table) {
            $table->id();
            $table->string('nama');
            $table->unsignedBigInteger('lab_id');
            $table->foreign('lab_id')->references('id')->on('labs')->cascadeOnDelete();
            $table->timestamps();
        });

        Schema::create('alat', function (Blueprint $table) {
            $table->id();
            $table->string('nama');
            $table->string('kode');
            $table->unsignedBigInteger('lab_id');
            $table->unsignedBigInteger('kategori_id');
            $table->unsignedInteger('stok_total')->default(0);
            $table->unsignedInteger('stok_tersedia')->default(0);
            $table->unsignedInteger('stok_rusak')->default(0);
            $table->text('keterangan')->nullable();
            $table->boolean('aktif')->default(true);
            $table->timestamps();

            $table->foreign('lab_id')->references('id')->on('labs')->cascadeOnDelete();
            $table->foreign('kategori_id')->references('id')->on('kategori')->cascadeOnDelete();
        });

        Schema::create('jadwal_lab', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('lab_id');
            $table->date('tanggal');
            $table->time('jam_mulai');
            $table->time('jam_selesai');
            $table->string('kegiatan');
            $table->timestamps();

            $table->foreign('lab_id')->references('id')->on('labs')->cascadeOnDelete();
            $table->index(['lab_id', 'tanggal', 'jam_mulai', 'jam_selesai']);
        });

        Schema::create('peminjaman', function (Blueprint $table) {
            $table->id();
            $table->string('kode');
            $table->unsignedBigInteger('user_id');
            $table->unsignedBigInteger('lab_id');
            $table->date('tgl_pinjam');
            $table->date('tgl_kembali');
            $table->time('jam_mulai')->nullable();
            $table->time('jam_selesai')->nullable();
            $table->string('tujuan')->nullable();
            $table->enum('status', ['pending', 'disetujui', 'ditolak', 'dipinjam', 'selesai', 'dibatalkan', 'terlambat'])->default('pending');
            $table->string('alasan_tolak')->nullable();
            $table->unsignedBigInteger('disetujui_oleh')->nullable();
            $table->date('tgl_kembali_aktual')->nullable();
            $table->text('kondisi_kembali')->nullable();
            $table->timestamps();

            $table->foreign('user_id')->references('id')->on('users')->cascadeOnDelete();
            $table->foreign('lab_id')->references('id')->on('labs')->cascadeOnDelete();
            $table->foreign('disetujui_oleh')->references('id')->on('users')->nullOnDelete();
        });

        Schema::create('detail_peminjaman', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('peminjaman_id');
            $table->unsignedBigInteger('alat_id');
            $table->unsignedInteger('jumlah');
            $table->unsignedInteger('jumlah_kembali')->nullable();
            $table->enum('kondisi_kembali', ['baik', 'rusak', 'hilang'])->nullable();
            $table->timestamps();

            $table->foreign('peminjaman_id')->references('id')->on('peminjaman')->cascadeOnDelete();
            $table->foreign('alat_id')->references('id')->on('alat')->cascadeOnDelete();
        });

        Schema::create('status_log', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('peminjaman_id');
            $table->unsignedBigInteger('user_id')->nullable();
            $table->string('status_sebelum')->nullable();
            $table->string('status_sesudah');
            $table->text('keterangan')->nullable();
            $table->timestamp('created_at')->nullable();

            $table->foreign('peminjaman_id')->references('id')->on('peminjaman')->cascadeOnDelete();
            $table->foreign('user_id')->references('id')->on('users')->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('status_log');
        Schema::dropIfExists('detail_peminjaman');
        Schema::dropIfExists('peminjaman');
        Schema::dropIfExists('jadwal_lab');
        Schema::dropIfExists('alat');
        Schema::dropIfExists('kategori');
        Schema::dropIfExists('labs');
        Schema::dropIfExists('users');
    }
};
