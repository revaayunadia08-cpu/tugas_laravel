<table border="1" style="width: 100%; text-align: center">
    <thead>
        <tr>
            <th>Nama Kelas</th>
            <th>Level</th>
            <th>Aksi</th>
        </tr>
    </thead>

    <a href="{{ route('classroom.create') }}">Create</a>

    <tbody>
        @forelse ($classroom as $class )
        <tr>
            <td>{{$class->name}}</td>
            <td>{{$class->level}}</td>
            <td>

                <a href="{{route('classroom.edit', $class) }}">edit</a>

                <form action="{{ route('classroom.destroy', $class->id) }}" method="POST">
                    @csrf @method('DELETE')
                    <button type="submit">Hapus</button>
                </form>
            </td>
        </tr>

        @empty
        <tr>
            <td colspan="2">Maaf data masih kosong</td>
        </tr>

        @endforelse
    </tbody>
</table>
