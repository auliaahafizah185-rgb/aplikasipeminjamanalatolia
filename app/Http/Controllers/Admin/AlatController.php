<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Alat;
use App\Models\Kategori;

class AlatController extends Controller
{
    public function index()
    {
        $alats = Alat::with('kategori')->get();

        return view('admin.alat.index', compact('alats'));
    }

    public function create()
    {
        $kategoris = Kategori::all();

        return view('admin.alat.create', compact('kategoris'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'kategori_id' => 'required',
            'kode_alat'   => 'required|unique:alat,kode_alat',
            'nama_alat'   => 'required',
            'stok'        => 'required|integer|min:0',
            'kondisi'     => 'required',
            'status'      => 'required',
        ]);

        Alat::create($request->all());

        return redirect()
            ->route('admin.alat.index')
            ->with('success', 'Data alat berhasil ditambahkan');
    }

    public function show(string $id)
    {
        $alat = Alat::findOrFail($id);

        return view('admin.alat.show', compact('alat'));
    }

    public function edit(Alat $alat)
    {
        $kategoris = Kategori::all();

        return view('admin.alat.edit', compact('alat', 'kategoris'));
    }

    public function update(Request $request, Alat $alat)
    {
        $request->validate([
            'kategori_id' => 'required',
            'kode_alat'   => 'required|unique:alat,kode_alat,' . $alat->id,
            'nama_alat'   => 'required',
            'stok'        => 'required|integer|min:0',
            'kondisi'     => 'required',
            'status'      => 'required',
        ]);

        $alat->update($request->all());

        return redirect()
            ->route('admin.alat.index')
            ->with('success', 'Data alat berhasil diupdate');
    }

    public function destroy(Alat $alat)
    {
        $alat->delete();

        return redirect()
            ->route('admin.alat.index')
            ->with('success', 'Data berhasil dihapus');
    }
}