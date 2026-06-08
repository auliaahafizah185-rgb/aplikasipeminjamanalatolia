@extends('layouts.app')

@section('content')

<div class="container">

    <div class="card shadow">

        <div class="card-header">
            Edit Data Alat
        </div>

        <div class="card-body">

            <form action="{{ route('admin.alat.update',1) }}"
                  method="POST">

                @csrf
                @method('PUT')

                <div class="mb-3">

                    <label>Nama Alat</label>

                    <input type="text"
                           value="Laptop Asus"
                           class="form-control">

                </div>

                <div class="mb-3">

                    <label>Stok</label>

                    <input type="number"
                           value="10"
                           class="form-control">

                </div>

                <button class="btn btn-primary">

                    Update

                </button>

                <a href="{{ route('admin.alat.index') }}"
                   class="btn btn-secondary">

                    Kembali

                </a>

            </form>

        </div>

    </div>

</div>

@endsection