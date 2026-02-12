<form action="{{ route ('student.update', $student->id) }}"
    method="POST">
    @method('PUT')
    @csrf

    <label>Nama:</label>
    <input type="text" name="name" placeholder="Masukkan Nama" value="{{$student->name}}">

    <label>Classroom_id:</label>
    <input type="number" name="classroom_id" placeholder="Masukkan Classroom_id" value="{{$student->classroom_id}}">

    <select name="gender">
    <option value="L" {{$student->gender == 'L' ? 'selected' : ''}}>Laki-laki</option>
    <option value="P" {{$student->gender == 'P' ? 'selected' : ''}}>Perempuan</option>
    </select>

    <button type="submit">Update</button>
</form>
