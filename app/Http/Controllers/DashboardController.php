<?php

namespace App\Http\Controllers;

use App\Models\Peminjaman;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();

        $stats = [
            'total_peminjaman' => Peminjaman::count(),
            'pending' => Peminjaman::where('status', 'pending')->count(),
            'disetujui' => Peminjaman::where('status', 'disetujui')->count(),
            'dipinjam' => Peminjaman::where('status', 'dipinjam')->count(),
            'terlambat' => Peminjaman::where('status', 'terlambat')->count(),
            'selesai' => Peminjaman::where('status', 'selesai')->count(),
        ];

        if ($user->role === 'peminjam') {
            $stats['miliku'] = Peminjaman::where('user_id', $user->id)->count();
            $peminjaman = Peminjaman::with(['user', 'lab'])
                ->where('user_id', $user->id)
                ->whereIn('status', ['pending', 'disetujui', 'dipinjam', 'terlambat'])
                ->latest()
                ->take(5)
                ->get();
        } else {
            $peminjaman = Peminjaman::with(['user', 'lab'])
                ->whereIn('status', ['pending', 'disetujui'])
                ->latest()
                ->take(5)
                ->get();
        }

        return view('dashboard.index', compact('stats', 'peminjaman'));
    }
}
