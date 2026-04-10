<h2>Data Buku</h2>

<a href="index.php?page=tambah_buku">Tambah Buku</a>

<table border="1">

<tr>
<th>No</th>
<th>Judul</th>
<th>Pengarang</th>
<th>Penerbit</th>
<th>Stok</th>
</tr>

<?php
$no=1;

while($row=$data->fetch_assoc()){
?>

<tr>

<td><?= $no++ ?></td>
<td><?= $row['judul'] ?></td>
<td><?= $row['pengarang'] ?></td>
<td><?= $row['penerbit'] ?></td>
<td><?= $row['stok'] ?></td>

</tr>

<?php } ?>

</table>