<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Tambah Buku</title>
</head>
<body>
    <h2>Form Tambah Buku</h2>

    <form action="{{ route('buku.store') }}" method="POST">
        @csrf
        <table>
            <tr>
                <td>Judul</td>
                <td>:</td>
                <td>
                    <input type="text" name="judul" value="{{ old('judul') }}" placeholder="Masukkan Judul Buku">
                    @error('judul')
                        <div style="color: red;">{{ $message }}</div>
                    @enderror
                </td>
            </tr>

            <tr>
                <td>Deskripsi</td>
                <td>:</td>
                <td>
                    <textarea name="deskripsi" rows="5" placeholder="Masukkan Deskripsi Buku">{{ old('deskripsi') }}</textarea>
                    @error('deskripsi')
                        <div style="color: red;">{{ $message }}</div>
                    @enderror
                </td>
            </tr>

            <tr>
                <td colspan="3">
                    <button type="submit" class="btn btn-sm btn-primary">SIMPAN</button>
                    <button type="reset" class="btn btn-sm btn-warning">RESET</button>
                </td>
            </tr>
        </table>
    </form>
</body>
</html>
