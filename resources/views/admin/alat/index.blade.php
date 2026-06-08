@extends('layouts.app')

@section('content')

<div class="card">
    <div class="card-header">
        <div class="d-flex justify-content-between align-items-center">
            <h3 class="card-title">Data Alat</h3>

            <a href="{{ route('admin.alat.create') }}"
                class="btn btn-primary btn-sm">
                <i class="fas fa-plus"></i> Tambah Alat
            </a>
        </div>
    </div>

    <div class="card-body">

        <div class="mb-3">
            <input type="text"
                class="form-control"
                placeholder="Cari nama alat...">
        </div>

        <table class="table table-bordered table-hover">
            <thead>
                <tr>
                    <th width="50">No</th>
                    <th>Nama Alat</th>
                    <th>Kategori</th>
                    <th>Stok</th>
                    <th>Status</th>
                    <th width="120">Aksi</th>
                </tr>
            </thead>

            <tbody>

                @forelse($alats as $index => $alat)

                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $alat->nama_alat }}</td>
                    
                    <td>{{ $alat->kategori->nama_kategori ?? '-' }}</td>
                    <td>{{ $alat->stok }}</td>
                    <td>
                        @if($alat->status == 'Tersedia')
                            <span class="badge bg-success">
                                Tersedia
                            </span>
                        @elseif($alat->status == 'Dipinjam')
                            <span class="badge bg-warning">
                                Dipinjam
                            </span>
                        @else
                            <span class="badge bg-danger">
                                Rusak
                            </span>
                        @endif
                    </td>

                    <td>

                        <a href="{{ route('admin.alat.edit', $alat->id) }}"
                            class="btn btn-warning btn-sm">
                            <i class="fas fa-edit"></i>
                        </a>

                        <form action="{{ route('admin.alat.destroy', $alat->id) }}"
                            method="POST"
                            class="d-inline">
                            @csrf
                            @method('DELETE')

                            <button type="submit"
                                class="btn btn-danger btn-sm"
                                onclick="return confirm('Yakin hapus data?')">
                                <i class="fas fa-trash"></i>
                            </button>
                        </form>

                    </td>
                </tr>

                @empty

                <tr>
                    <td colspan="6" class="text-center">
                        Belum ada data alat
                    </td>
                </tr>

                @endforelse

            </tbody>
        </table>

    </div>
</div>

@endsection