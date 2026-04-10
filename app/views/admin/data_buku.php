<?php

require_once __DIR__ . "/../../../config/database.php";

$db = new Database();
$conn = $db->connect();

$data = $conn->query("SELECT * FROM buku");

?>
<div class="table-section">

<h2>Data Buku</h2>

<table>

<tr>
<th>No</th>
<th>Judul</th>
<th>Pengarang</th>
<th>Penerbit</th>
<th>Tahun</th>
<th>Stok</th>
<th>Cover</th>
<th>Aksi</th>
</tr>

<?php
$no=1;
while($row = $data->fetch_assoc()){
?>

<tr>

<td><?php echo $no++; ?></td>
<td><?php echo $row['judul']; ?></td>
<td><?php echo $row['pengarang']; ?></td>
<td><?php echo $row['penerbit']; ?></td>
<td><?php echo $row['tahun']; ?></td>
<td><?php echo $row['stok']; ?></td>
<td>
<img src="uploads/<?php echo $row['cover']; ?>" width="60">
</td>
<td>
<a href="index.php?page=edit_buku&id=<?php echo $row['id_buku']; ?>">Edit</a>
<a href="index.php?page=hapus_buku&id=<?php echo $row['id_buku']; ?>" onclick="return confirm('Yakin?')">Hapus</a>
</td>

</tr>

<?php } ?>

</table>

</div>