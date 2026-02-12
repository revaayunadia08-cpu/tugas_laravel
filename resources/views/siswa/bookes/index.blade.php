<table border="1" style="width: 100%; text-align: center">
    <thead>
        <tr>
            <th>Nama</th>
            <th>Kategori</th>
            <th>Aksi</th>

        </tr>
    </thead>

    <a href="{{ route('bookes.create') }}">Create</a>

    <tbody>
        @forelse ($bookes as $bok )
        <tr>
            <td>{{$bok->name}}</td>
            <td>{{$bok->Kategori}}</td>
            <td>


                <a href="{{route('bookes.edit', $bok) }}">edit</a>

                <form action="{{ route('bookes.destroy', $bok->id) }}" method="POST">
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
