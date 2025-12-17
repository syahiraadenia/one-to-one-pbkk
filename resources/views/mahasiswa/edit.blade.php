<!DOCTYPE html>
<html>
<head>
    <title>Edit Mahasiswa</title>
</head>
<body>
    <h1>Edit Mahasiswa</h1>

    <form action="{{ route('mahasiswa.update', $mahasiswa->id) }}" method="POST">
        @csrf
        @method('PUT')

        <label>Nama:</label>
        <input type="text" name="nama" value="{{ old('nama', $mahasiswa->nama) }}" required><br>

        <label>NIM:</label>
        <input type="text" name="nim" value="{{ old('nim', $mahasiswa->nim) }}" required><br>

        <label>Alamat:</label>
        <input type="text" name="alamat" value="{{ old('alamat', $mahasiswa->profil->alamat ?? '') }}" required><br>

        <label>No. HP:</label>
        <input type="text" name="no_hp" value="{{ old('no_hp', $mahasiswa->profil->no_hp ?? '') }}" required><br>

        <label>Tanggal Lahir:</label>
        <input type="date" name="tanggal_lahir" value="{{ old('tanggal_lahir', $mahasiswa->profil->tanggal_lahir ?? '') }}" required><br>

        <button type="submit">Update</button>
    </form>

    <a href="{{ route('mahasiswa.index') }}">Kembali</a>
</body>
</html>
