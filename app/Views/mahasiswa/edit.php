<h2>Edit Mahasiswa</h2>
<form method="post" action="/mahasiswa-ui/update/<?= $data['id'] ?>">
    <input name="nama" value="<?= $data['nama'] ?>"><br>
    <input name="nim" value="<?= $data['nim'] ?>"><br>
    <input name="jurusan" value="<?= $data['jurusan'] ?>"><br>
    <button>Update</button>
</form>
