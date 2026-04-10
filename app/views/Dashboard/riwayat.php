<?php

if(!isset($_SESSION['login']) || $_SESSION['role']!='pengguna'){
header("Location:index.php?page=login");
exit;
}

require_once "../config/database.php";

$db = new Database();
$conn = $db->connect();

$id_anggota = $_SESSION['id_anggota'];

$query = "
SELECT peminjaman.*, buku.judul
FROM peminjaman
JOIN buku ON buku.id_buku = peminjaman.id_buku
WHERE peminjaman.id_anggota='$id_anggota'
ORDER BY peminjaman.id_pinjam DESC
";

$data = $conn->query($query);
?>

<!DOCTYPE html>
<html>

<head>

<title>Riwayat Peminjaman</title>

<link rel="stylesheet" href="/perpustakaan/public/css/dashboard.css">

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">

<style>

.status-dipinjam{
color:orange;
font-weight:600;
}

.status-telat{
color:red;
font-weight:600;
}

.status-kembali{
color:green;
font-weight:600;
}

.btn-kembali{
background:#16a34a;
color:white;
padding:6px 12px;
border-radius:6px;
text-decoration:none;
font-size:14px;
}

.btn-kembali:hover{
background:#15803d;
}

</style>

</head>

<body>

<div class="layout">

<!-- SIDEBAR -->
<div class="sidebar">

<h2>📚 PerpusApp</h2>

<ul>

<li>
<a href="index.php?page=dashboard_pengguna">Dashboard</a>
</li>

<li class="active">
Riwayat Peminjaman
</li>

<li>
<a href="index.php?page=logout">Logout</a>
</li>

</ul>

</div>


<!-- MAIN -->
<div class="main">

<div class="topbar">

<h1>Riwayat Peminjaman</h1>

<p>Selamat datang <b><?php echo $_SESSION['nama']; ?></b></p>

</div>


<div class="table-section">

<h2>Data Peminjaman Buku</h2>

<table>

<tr>
<th>No</th>
<th>Judul Buku</th>
<th>Tanggal Pinjam</th>
<th>Jatuh Tempo</th>
<th>Status</th>
<th>Denda</th>
<th>Aksi</th>
</tr>

<?php

$no = 1;
$hari_ini = date("Y-m-d");

while($row = $data->fetch_assoc()){

$status = "";
$denda = 0;

if($row['status']=="kembali"){

$status = "<span class='status-kembali'>Kembali</span>";
$denda = 0;

}else{

if($hari_ini > $row['tanggal_kembali']){

$status = "<span class='status-telat'>Telat</span>";

$hari_telat = (strtotime($hari_ini) - strtotime($row['tanggal_kembali'])) / 86400;
$denda = $hari_telat * 2000;

}else{

$status = "<span class='status-dipinjam'>Dipinjam</span>";
$denda = 0;

}

}

?>

<tr>

<td><?php echo $no++; ?></td>

<td><?php echo $row['judul']; ?></td>

<td><?php echo $row['tanggal_pinjam']; ?></td>

<td><?php echo $row['tanggal_kembali']; ?></td>

<td><?php echo $status; ?></td>

<td>Rp <?php echo number_format($denda); ?></td>

<td>

<?php if($row['status']=="dipinjam"){ ?>

<a class="btn-kembali"
href="index.php?page=kembalikan&id=<?php echo $row['id_pinjam']; ?>">
Kembalikan
</a>

<?php } else { ?>

-

<?php } ?>

</td>

</tr>

<?php } ?>

</table>

</div>

</div>

</div>

</body>
</html>