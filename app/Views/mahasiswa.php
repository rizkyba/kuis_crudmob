<!DOCTYPE html>
<html>
<head>
    <title>CRUD Mahasiswa</title>
</head>
<body>

<h2>Tambah Mahasiswa</h2>

<form method="post" action="/mahasiswa/simpan">
    <input type="text" name="nama" placeholder="Nama" required><br>
    <input type="text" name="nim" placeholder="NIM" required><br>
    <input type="text" name="jurusan" placeholder="Jurusan" required><br>
    <button type="submit">Simpan</button>
</form>

</body>
</html>
