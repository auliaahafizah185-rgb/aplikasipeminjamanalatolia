@extends('layouts.app')

@section('content')

<div class="row justify-content-center">

    <div class="col-md-8">

        <div class="card">

            <div class="card-header">
                <h3 class="card-title">Tambah Data Alat</h3>
            </div>

            <form action="{{ route('admin.alat.store') }}" method="POST">

                @csrf

                <div class="card-body">

                    <div class="mb-3">
                        <label>Kategori</label>
                        <select name="kategori_id" class="form-control" required>
                            <option value="">-- Pilih Kategori --</option>

                            @foreach($kategoris as $kategori)
                                <option value="{{ $kategori->id }}">
                                    {{ $kategori->nama_kategori }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-3">
                        <label>Kode Alat</label>
                        <input type="text"
                               name="kode_alat"
                               class="form-control"
                               required>
                    </div>

                    <div class="mb-3">
                        <label>Nama Alat</label>
                        <input type="text"
                               name="nama_alat"
                               class="form-control"
                               required>
                    </div>

                    <div class="mb-3">
                        <label>Stok</label>
                        <input type="number"
                               name="stok"
                               class="form-control"
                               required>
                    </div>

                    <div class="mb-3">
                        <label>Kondisi</label>
                        <select name="kondisi" class="form-control">
                            <option value="Baik">Baik</option>
                            <option value="Rusak">Rusak</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label>Status</label>
                        <select name="status" class="form-control">
                            <option value="Tersedia">Tersedia</option>
                            <option value="Dipinjam">Dipinjam</option>
                        </select>
                    </div>

                </div>

                <div class="card-footer">

                    <button type="submit" class="btn btn-primary">
                        Simpan
                    </button>

                    <a href="{{ route('admin.alat.index') }}"
                       class="btn btn-secondary">
                        Kembali
                    </a>

                </div>

            </form>

        </div>

    </div>

</div>

@endsection