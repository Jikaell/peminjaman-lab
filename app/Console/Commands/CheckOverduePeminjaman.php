<?php

namespace App\Console\Commands;

use App\Models\Peminjaman;
use App\Services\PeminjamanService;
use Illuminate\Console\Command;

class CheckOverduePeminjaman extends Command
{
    protected $signature = 'peminjaman:check-overdue';
    protected $description = 'Tandai peminjaman yang sudah lewat tanggal kembali';

    public function handle(PeminjamanService $service): int
    {
        $overdue = Peminjaman::where('status', 'dipinjam')
            ->whereDate('tgl_kembali', '<', now()->format('Y-m-d'))
            ->get();

        foreach ($overdue as $peminjaman) {
            $service->tandaiTerlambat($peminjaman);
            $this->info("Peminjaman {$peminjaman->kode} ditandai terlambat.");
        }

        $this->info("Selesai. {$overdue->count()} peminjaman ditandai terlambat.");
        return self::SUCCESS;
    }
}
