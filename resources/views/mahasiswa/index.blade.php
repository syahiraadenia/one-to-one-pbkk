<!DOCTYPE html>
<html>
<head>
    <title>Daftar Mahasiswa</title>
</head>
<body>
    <h1>Daftar Mahasiswa</h1>
    <a href="{{ route('mahasiswa.create') }}">Tambah Mahasiswa</a>
    <table border="1" cellpadding="5">
        <tr>
            <th>No</th>
            <th>Nama</th>
            <th>NIM</th>
            <th>Alamat</th>
            <th>No. HP</th>
            <th>Tanggal Lahir</th>
            <th>Aksi</th>
        </tr>
        @foreach($mahasiswas as $m)
        <tr>
            <td>{{ $loop->iteration }}</td>
            <td>{{ $m->nama }}</td>
            <td>{{ $m->nim }}</td>
            <td>{{ $m->profil->alamat ?? '-' }}</td>
            <td>{{ $m->profil->no_hp ?? '-' }}</td>
            <td>{{ $m->profil->tanggal_lahir ?? '-' }}</td>
            <td>
                <a href="{{ route('mahasiswa.edit', $m->id) }}">Edit</a>
                <form action="{{ route('mahasiswa.destroy', $m->id) }}" method="POST" style="display:inline;">
                    @csrf
                    @method('DELETE')
                    <button type="submit" onclick="return confirm('Hapus data ini?')">Hapus</button>
                </form>
            </td>
        </tr>
        @endforeach
    </table>
</body>
</html>
