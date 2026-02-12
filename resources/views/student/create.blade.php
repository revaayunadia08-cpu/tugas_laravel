<form action="{{route ('student.store') }}" method="POST">
    @csrf

    <label>Nama:</label><br>
    <input type="text" name="name" placeholder="Nama">

   <label>Pilih Kelas:</label>
<select name="classroom_id" required>
    <option value="">-- Pilih Kelas --</option>
    @foreach ($classrooms as $item)
        <option value="{{ $item->id }}">{{ $item->name }} (Level {{ $item->level }})</option>
    @endforeach
</select>

    <lebel>Gender:</lebel><br>
    <select name="gender" required>
        <option value="">-- Pilih Gender --</option>
        <option value="L">Laki-laki</option>
        <option value="P">Perempuan</option>
    </select>

    <button type="submit">Tambah</button>
</form>
