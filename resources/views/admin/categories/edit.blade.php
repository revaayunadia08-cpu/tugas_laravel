<form action="{{ route ('categories.update', $category->id) }}"
    method="POST">
    @method('PUT')
    @csrf

    <input type="text" name="name" placeholder="Nama Kegiatan" value="{{$category->name}}">
    <button type="submit">Update</button>
</form>
