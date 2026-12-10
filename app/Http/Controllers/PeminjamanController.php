<?php

namespace App\Http\Controllers;

use App\Http\Requests\StorePeminjamanRequest;
use App\Http\Requests\UpdatePeminjamanRequest;
use App\Http\Requests\ReturnPeminjamanRequest;
use App\Models\Peminjaman;
use App\Services\PeminjamanService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PeminjamanController extends Controller
{
    public function __construct(
        private readonly PeminjamanService $service,
    ) {}

    /**
     * Dashboard peminjaman. Peminjam lihat miliknya, laboran/admin lihat semua.
     */
    public function index(Request $request): View
    {
        $query = Peminjaman::with(['user', 'lab', 'details.alat', 'disetujuioleh']);

        if ($request->user()->role === 'peminjam') {
            $query->where('user_id', $request->user()->id);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->input('status'));
        }

        $peminjaman = $query->latest('created_at')->paginate(10);
        return view('peminjaman.index', compact('peminjaman'));
    }

    /**
     * Detail peminjaman.
     */
    public function show(int $id): View
    {
        $query = Peminjaman::with(['user', 'lab', 'details.alat', 'disetujuioleh', 'statusLog.user']);
        if (auth()->user()->role === 'peminjam') {
            $query->where('user_id', auth()->id());
        }
        $peminjaman = $query->findOrFail($id);
        return view('peminjaman.show', compact('peminjaman'));
    }

    /**
     * Form peminjaman baru.
     */
    public function create(): View
    {
        $labs = \App\Models\Lab::where('aktif', true)->get();
        $alat = \App\Models\Alat::where('aktif', true)->where('stok_tersedia', '>', 0)
            ->with(['lab', 'kategori'])->get();
        return view('peminjaman.create', compact('labs', 'alat'));
    }

    /**
     * Simpan peminjaman baru.
     */
    public function store(StorePeminjamanRequest $request): RedirectResponse
    {
        $validated = $request->validated();
        $details = $validated['details'] ?? [];

        // BR-01, BR-02, BR-03, BR-05: validasi bisnis di controller
        // (FormRequest after() tidak bisa tambah error di Laravel 11)
        try {
            $peminjaman = $this->service->buatPeminjaman(
                $request->user(),
                $validated,
                $details
            );
        } catch (\Exception $e) {
            return back()->withErrors([], 'lab_id')->withInput()->with('error', $e->getMessage());
        }

        return redirect()
            ->route('peminjaman.show', $peminjaman->id)
            ->with('success', 'Peminjaman berhasil diajukan. Menunggu persetujuan laboran.');
    }

    /**
     * Setujui atau tolak peminjaman.
     */
    public function update(UpdatePeminjamanRequest $request, int $id): RedirectResponse
    {
        $peminjaman = Peminjaman::findOrFail($id);
        $validated = $request->validated();

        if ($validated['status'] === 'disetujui') {
            try {
                $this->service->setujuiPeminjaman($peminjaman, $request->user());
            } catch (\Exception $e) {
                return back()->with('error', $e->getMessage());
            }
            return back()->with('success', 'Peminjaman disetujui.');
        }

        if ($validated['status'] === 'ditolak') {
            $this->service->tolakPeminjaman($peminjaman, $request->user(), $validated['alasan_tolak']);
            return back()->with('success', 'Peminjaman ditolak.');
        }

        return back()->with('error', 'Status tidak valid.');
    }

    /**
     * Batalkan peminjaman (peminjam sendiri).
     */
    public function batalkan(Request $request, int $id): RedirectResponse
    {
        $peminjaman = Peminjaman::findOrFail($id);

        if ($peminjaman->user_id !== $request->user()->id && !$request->user()->isAdmin()) {
            abort(403, 'Hanya peminjam sendiri yang bisa membatalkan.');
        }

        try {
            $this->service->batalkanPeminjaman($peminjaman, $request->user());
        } catch (\Exception $e) {
            return back()->with('error', $e->getMessage());
        }

        return back()->with('success', 'Peminjaman dibatalkan.');
    }

    /**
     * Serah terima alat (laboran).
     */
    public function serahTerima(Request $request, int $id): RedirectResponse
    {
        $peminjaman = Peminjaman::findOrFail($id);

        try {
            $this->service->serahTerima($peminjaman, $request->user());
        } catch (\Exception $e) {
            return back()->with('error', $e->getMessage());
        }

        return back()->with('success', 'Serah terima selesai. Stok telah dikurangi.');
    }

    /**
     * Form pengembalian.
     */
    public function formKembali(int $id): View
    {
        $peminjaman = Peminjaman::with('details.alat')->findOrFail($id);
        return view('peminjaman.kembali', compact('peminjaman'));
    }

    /**
     * Proses pengembalian.
     */
    public function kembalikan(ReturnPeminjamanRequest $request, int $id): RedirectResponse
    {
        $peminjaman = Peminjaman::with('details.alat')->findOrFail($id);
        $validated = $request->validated();

        // Bangun detail pengembalian per alat
        $details = [];
        foreach ($peminjaman->details as $pd) {
            $input = $validated['details'][$pd->alat_id] ?? null;
            if ($input) {
                $details[$pd->alat_id] = [
                    'jumlah_kembali' => $input['jumlah_kembali'],
                    'kondisi_kembali' => $input['kondisi_kembali'],
                ];
            }
        }

        try {
            $this->service->kembalikan($peminjaman, $request->user(), $details);
        } catch (\Exception $e) {
            return back()->with('error', $e->getMessage());
        }

        return back()->with('success', 'Pengembalian selesai. Stok telah diupdate.');
    }
}
