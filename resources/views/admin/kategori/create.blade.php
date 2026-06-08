<h2>Tambah Kategori</h2>

<form action="{{ route('admin.kategori.store') }}" method="POST">
    @csrf
    <input type="text" name="nama_kategori" placeholder="Nama Kategori">
    <button type="submit">Simpan</button>
</form>