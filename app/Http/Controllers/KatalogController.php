<?php

namespace App\Http\Controllers;

use App\Models\Alat;
use App\Models\Kategori;
use App\Models\Lab;
use App\Models\JadwalLab;
use Illuminate\Http\Request;
use Illuminate\View\View;

class KatalogController extends Controller
{
    public function index(Request $request): View
    {
        $labs = Lab::with(['kategori', 'alat'])->get();

        $alat = Alat::with(['lab', 'kategori'])
            ->where('aktif', true)
            ->when($request->filled('lab_id'), fn ($q) => $q->where('lab_id', $request->input('lab_id')))
            ->when($request->filled('kategori_id'), fn ($q) => $q->where('kategori_id', $request->input('kategori_id')))
            ->get();

        $jadwal = JadwalLab::with('lab')
            ->whereDate('tanggal', '>=', now()->format('Y-m-d'))
            ->get()
            ->groupBy('lab_id');

        return view('katalog.index', compact('labs', 'alat', 'jadwal'));
    }
}
