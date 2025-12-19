<h2>Data Mahasiswa</h2>
<a href="/mahasiswa-ui/create">Tambah</a>

<table border="1">
<tr>
    <th>Nama</th><th>NIM</th><th>Jurusan</th><th>Aksi</th>
</tr>
<?php foreach ($data as $m): ?>
<tr>
    <td><?= $m['nama'] ?></td>
    <td><?= $m['nim'] ?></td>
    <td><?= $m['jurusan'] ?></td>
    <td>
        <a href="/mahasiswa-ui/edit/<?= $m['id'] ?>">Edit</a>
        <a href="/mahasiswa-ui/delete/<?= $m['id'] ?>">Hapus</a>
    </td>
</tr>
<?php endforeach ?>
</table>
