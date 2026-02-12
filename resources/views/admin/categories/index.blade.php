<table border="1" style="width: 100%; text-align: center">
    <thead>
        <tr>
            <th>Nama</th>
            <th>Aksi</th>
        </tr>
    </thead>

    <a href="{{ route('categories.create') }}">Create</a>
    
    <tbody>
        @forelse ($categories as $cat )
        <tr>
            <td>{{$cat->name}}</td>
            <td>


                <a href="{{route('categories.edit', $cat) }}">edit</a>

                <form action="{{ route('categories.destroy', $cat->id) }}" method="POST">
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
