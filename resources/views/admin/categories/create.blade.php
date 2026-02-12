<form action="{{route ('categories.store') }}" method="POST">
    @csrf
    <input type="text" name="name" placeholder="Nama Kategori">
    <button type="submit">Tambah</button>
</form>
