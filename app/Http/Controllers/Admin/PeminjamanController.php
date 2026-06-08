<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Peminjaman;
use App\Models\Alat;

class PeminjamanController extends Controller
{
    public function index()
    {
        $peminjaman = Peminjaman::with('alat','user')->get();
        return view('admin.peminjaman.index', compact('peminjaman'));
    }

    public function updateStatus(Request $request, $id)
    {
        $peminjaman = Peminjaman::findOrFail($id);

        $peminjaman->status = $request->status;
        $peminjaman->save();

        // jika disetujui → kurangi stok
        if ($request->status == 'Disetujui') {
            $alat = Alat::find($peminjaman->alat_id);
            $alat->stok -= $peminjaman->jumlah;
            $alat->save();
        }

        return back()->with('success', 'Status diperbarui');
    }
}