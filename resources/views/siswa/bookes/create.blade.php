<form action="{{route ('bookes.store') }}" method="POST">
    @csrf
    <input type="text" name="name" placeholder="Nama Kategori">
    <input type="text" name="Kategori" placeholder="Nama Kategori">

    <button type="submit">Tambah</button>
</form>
