<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Alat;
use App\Models\Peminjaman;

class DashboardController extends Controller
{
    public function index()
    {
        return view('admin.dashboard', [
            'totalAlat' => 0,
            'totalPeminjaman' => Peminjaman::count(),
            'dipinjam' => Peminjaman::where('status', 'Dipinjam')->count(),
            'dikembalikan' => 0,
        ]);
    }
}