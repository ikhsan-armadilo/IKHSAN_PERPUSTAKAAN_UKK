<?php
$query = mysqli_query($conn,"
SELECT peminjaman.*, buku.judul, anggota.nama
FROM peminjaman
JOIN buku ON buku.id_buku=peminjaman.id_buku
JOIN anggota ON anggota.id_anggota=peminjaman.id_anggota
");
?>
<div class="table-section">

<h2>Data Peminjaman</h2>

<table>

<tr>
<th>No</th>
<th>Nama</th>
<th>Buku</th>
<th>Tanggal Pinjam</th>
<th>Tanggal Kembali</th>
<th>Status</th>
</tr>

<?php
$no=1;
while($row=mysqli_fetch_assoc($query)){
?>

<tr>
<td><?php echo $no++; ?></td>
<td><?php echo $row['nama']; ?></td>
<td><?php echo $row['judul']; ?></td>
<td><?php echo $row['tanggal_pinjam']; ?></td>
<td><?php echo $row['tanggal_kembali']; ?></td>
<td><?php echo $row['status']; ?></td>
</tr>

<?php } ?>

</table>

</div>