<form action="{{route ('classroom.store') }}" method="POST">
    @csrf
    <input type="text" name="name" placeholder="Nama Kelas">
    <input type="text" name="level" placeholder="Angka Level">

    <button type="submit">Tambah</button>
</form>
