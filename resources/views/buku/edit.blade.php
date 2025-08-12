<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Buku</title>
</head>
<body>

    <h1>Edit Data Buku</h1>

    <form action="{{ route('buku.update', $buku->id) }}" method="POST">
        @csrf
        @method('PUT')

        <table>
            <tr>
                <td>JUDUL</td>
                <td>:</td>
                <td>
                    <input type="text" name="judul" value="{{ old('judul', $buku->judul) }}" placeholder="Masukkan Judul Buku">
                    @error('judul')
                        <div style="color: red;">{{ $message }}</div>
                    @enderror
                </td>
            </tr>

            <tr>
                <td>DESKRIPSI</td>
                <td>:</td>
                <td>
                    <textarea name="deskripsi" rows="5" placeholder="Masukkan Deskripsi Buku">{{ old('deskripsi', $buku->deskripsi) }}</textarea>
                    @error('deskripsi')
                        <div style="color: red;">{{ $message }}</div>
                    @enderror
                </td>
            </tr>

            <tr>
                <td colspan="3">
                    <button type="submit" class="btn btn-primary">SIMPAN</button>
                    <button type="reset" class="btn btn-warning">RESET</button>
                </td>
            </tr>
        </table>
    </form>

</body>
</html>
