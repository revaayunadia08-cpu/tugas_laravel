<table border="1" style="width: 100%; text-align: center">
    <thead>
        <tr>
            <th>Nama</th>
            <th>Classroom_id</th>
            <th>Gender</th>
            <th>Aksi</th>
        </tr>
    </thead>

    <a href="{{ route('student.create') }}">Create</a>

    <tbody>
        @forelse ($student as $stu )
        <tr>
            <td>{{$stu->name}}</td>
            <td>{{$stu->classroom->name ?? 'Kelas Tidak Ditemukan' }}</td>
            <td>{{$stu->gender == 'L' ? 'Laki-laki' : 'Perempuan'}}</td>
            <td>

                <a href="{{route('student.edit', $stu) }}">edit</a>

                <form action="{{ route('student.destroy', $stu->id) }}" method="POST">
                    @csrf @method('DELETE')
                    <button type="submit">Hapus</button>
                </form>
            </td>
        </tr>

        @empty
        <tr>
            <td colspan="3">Maaf data masih kosong</td>
        </tr>

        @endforelse
    </tbody>
</table>
