<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Pengembalian;
use App\Models\Peminjaman;
use App\Models\Alat;

class PengembalianController extends Controller
{
    public function index()
    {
        $pengembalian = Pengembalian::with('peminjaman.alat','peminjaman.user')->get();
        return view('admin.pengembalian.index', compact('pengembalian'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'peminjaman_id' => 'required',
            'kondisi' => 'required'
        ]);

        $peminjaman = Peminjaman::findOrFail($request->peminjaman_id);

        // simpan pengembalian
        Pengembalian::create([
            'peminjaman_id' => $peminjaman->id,
            'tanggal_pengembalian' => now(),
            'kondisi' => $request->kondisi,
            'denda' => $request->denda ?? 0,
            'keterangan' => $request->keterangan
        ]);

        // update status peminjaman
        $peminjaman->status = 'Dikembalikan';
        $peminjaman->save();

        // kembalikan stok
        $alat = Alat::find($peminjaman->alat_id);
        $alat->stok += $peminjaman->jumlah;
        $alat->save();

        return back()->with('success','Pengembalian berhasil');
    }
}