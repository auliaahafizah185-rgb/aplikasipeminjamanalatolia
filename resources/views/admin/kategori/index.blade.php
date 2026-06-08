@extends('layouts.app')

@section('content')

<div class="card">

    <div class="card-header d-flex justify-content-between">
        <h3 class="card-title">Data Kategori</h3>

        <a href="{{ route('admin.kategori.create') }}"
           class="btn btn-primary btn-sm">
            + Tambah
        </a>
    </div>

    <div class="card-body">

        <table class="table table-bordered table-hover">

            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama Kategori</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>

                @foreach($kategoris as $i => $kategori)

                <tr>
                    <td>{{ $i + 1 }}</td>
                    <td>{{ $kategori->nama_kategori }}</td>
                    <td>

                        <a href="{{ route('admin.kategori.edit', $kategori->id) }}"
                           class="btn btn-warning btn-sm">
                            Edit
                        </a>

                        <form action="{{ route('admin.kategori.destroy', $kategori->id) }}"
                              method="POST"
                              class="d-inline">

                            @csrf
                            @method('DELETE')

                            <button class="btn btn-danger btn-sm"
                                    onclick="return confirm('Hapus data?')">
                                Hapus
                            </button>

                        </form>

                    </td>
                </tr>

                @endforeach

            </tbody>

        </table>

    </div>

</div>

@endsection