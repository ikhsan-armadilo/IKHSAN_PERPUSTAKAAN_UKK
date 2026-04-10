<?php
require_once __DIR__ . "/../../../config/database.php";
$db = new Database();
$conn = $db->connect();
?>

<div class="table-section">

<h2>Laporan Peminjaman</h2>

<table>

<tr>
<th>No</th>
<th>Nama</th>
<th>Buku</th>
<th>Tgl Pinjam</th>
<th>Tgl Kembali</th>
<th>Denda</th>
</tr>

<?php

$no = 1;

$q = mysqli_query($conn,"
SELECT a.nama,b.judul,p.tanggal_pinjam,p.tanggal_kembali,p.denda
FROM peminjaman p
JOIN anggota a ON p.id_anggota=a.id_anggota
JOIN buku b ON p.id_buku=b.id_buku
");

while($d = mysqli_fetch_assoc($q)){
?>

<tr>

<td><?php echo $no++; ?></td>
<td><?php echo $d['nama']; ?></td>
<td><?php echo $d['judul']; ?></td>
<td><?php echo $d['tanggal_pinjam']; ?></td>
<td><?php echo $d['tanggal_kembali']; ?></td>
<td>Rp <?php echo number_format($d['denda']); ?></td>

</tr>

<?php } ?>

</table>

</div>