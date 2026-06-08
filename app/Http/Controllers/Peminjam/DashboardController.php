<?php

namespace App\Http\Controllers\Peminjam;

use App\Http\Controllers\Controller;
use App\Models\Peminjaman;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $userId = Auth::id();

        $total = Peminjaman::where('user_id', $userId)->count();

        $menunggu = Peminjaman::where('user_id', $userId)
            ->where('status', 'Menunggu')
            ->count();

        $disetujui = Peminjaman::where('user_id', $userId)
            ->where('status', 'Disetujui')
            ->count();

        $dikembalikan = Peminjaman::where('user_id', $userId)
            ->where('status', 'Dikembalikan')
            ->count();

        return view('peminjam.dashboard', compact(
            'total',
            'menunggu',
            'disetujui',
            'dikembalikan'
        ));
    }
}