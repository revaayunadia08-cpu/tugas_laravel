<form action="{{ route ('classroom.update', $classroom->id) }}"
    method="POST">
    @method('PUT')
    @csrf

    <label>Nama Kelas:</label>
    <input type="text" name="name" placeholder="Masukkan Nama Kelas" value="{{$classroom->name}}">

    <label>Level:</label>
    <input type="text" name="level" placeholder="Masukkan level" value="{{$classroom->level}}">

    <button type="submit">Update</button>
</form>
