<form action="{{ route ('bookes.update', $booke->id) }}"
    method="POST">
    @method('PUT')
    @csrf

    <input type="text" name="name" placeholder="Nama Kegiatan" value="{{$booke->name}}">
    <input type="text" name="Kategori" placeholder="Nama Kegiatan" value="{{$booke->Kategori}}">
    <button type="submit">Update</button>
</form>
