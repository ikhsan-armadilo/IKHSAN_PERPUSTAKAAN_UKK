<?php
require_once __DIR__ . "/../../../config/database.php";

$db = new Database();
$conn = $db->connect();

$data = mysqli_query($conn,"SELECT * FROM anggota");
?>
<link rel="stylesheet" href="/perpustakaan/public/css/admin.css">
<div class="table-section">

<h2>Data Anggota</h2>

<table>

<tr>
<th>No</th>
<th>Nama</th>
<th>Kelas</th>
<th>Alamat</th>
</tr>

<?php
$no=1;
while($row=mysqli_fetch_assoc($data)){
?>

<tr>
<td><?php echo $no++; ?></td>
<td><?php echo $row['nama']; ?></td>
<td><?php echo $row['kelas']; ?></td>
<td><?php echo $row['alamat']; ?></td>
</tr>

<?php } ?>

</table>

</div>