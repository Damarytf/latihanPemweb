<!-- resources/views/buku/index.blade.php -->

<a href="{{ route('buku.create') }}">TAMBAH BUKU</a>

<table class="table border-s">
    <thead>
        <tr>
            <th>Judul</th>
            <th>Deskripsi</th>
            <th>Edit/Delete</th>
        </tr>
    </thead>
    <tbody>
        @forelse ($buku as $bukus)
            <tr>
                <td>{{ $bukus->judul }}</td>
                <td>{{ $bukus->deskripsi }}</td>
                <td>
                    <a href="{{ route('buku.edit', $bukus->id) }}">Edit</a> |
                    <form action="{{ route('buku.destroy', $bukus->id) }}" method="POST" style="display:inline;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" onclick="return confirm('Yakin ingin menghapus?')">Hapus</button>
                    </form>
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="3">Data Buku belum tersedia.</td>
            </tr>
        @endforelse
    </tbody>
</table>

{{ $buku->links() }}
