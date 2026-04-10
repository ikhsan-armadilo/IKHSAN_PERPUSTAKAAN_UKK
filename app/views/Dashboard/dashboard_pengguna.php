<?php

if(!isset($_SESSION['login']) || $_SESSION['role']!='pengguna'){
header("Location:index.php?page=login");
exit;
}

require_once "../config/database.php";

$db = new Database();
$conn = $db->connect();

$id_anggota = $_SESSION['id_anggota'];

/* statistik buku dipinjam */
$q1 = $conn->query("SELECT COUNT(*) as total 
FROM peminjaman 
WHERE id_anggota='$id_anggota' AND status='dipinjam'");
$dipinjam = $q1->fetch_assoc()['total'];

/* statistik buku kembali */
$q2 = $conn->query("SELECT COUNT(*) as total 
FROM peminjaman 
WHERE id_anggota='$id_anggota' AND status='kembali'");
$kembali = $q2->fetch_assoc()['total'];

/* statistik telat */
$q3 = $conn->query("SELECT COUNT(*) as total
FROM peminjaman
WHERE id_anggota='$id_anggota'
AND (
(status='dipinjam' AND tanggal_kembali < CURDATE())
OR status='telat'
)");
$telat = $q3->fetch_assoc()['total'];

/* ambil buku */
$buku = $conn->query("SELECT * FROM buku");

?>

<!DOCTYPE html>
<html>

<head>

<title>Dashboard Pengguna</title>

<link rel="stylesheet" href="/perpustakaan/public/css/dashboard.css">

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">

</head>

<body>

<div class="layout">

<!-- SIDEBAR -->
<div class="sidebar">

<h2>📚 Perpusikh</h2>

<ul>

<li class="active">
Dashboard
</li>

<li>
<a href="index.php?page=riwayat">Riwayat Peminjaman</a>
</li>

<li>
<a href="index.php?page=logout">Logout</a>
</li>

</ul>

</div>


<!-- MAIN -->
<div class="main">

<!-- TOPBAR -->
<div class="topbar">

<h1>Dashboard Pengguna</h1>

<p>Selamat datang <b><?php echo $_SESSION['nama']; ?></b></p>

</div>


<!-- CARD STATISTIK -->
<div class="cards">

<div class="card">
<h3>Buku Dipinjam</h3>
<p><?php echo $dipinjam; ?></p>
</div>

<div class="card">
<h3>Buku Dikembalikan</h3>
<p><?php echo $kembali; ?></p>
</div>

<div class="card">
<h3>Status Telat</h3>
<p><?php echo $telat; ?></p>
</div>

</div>


<!-- DAFTAR BUKU STYLE CARD -->
<div class="book-section">

<h2>Daftar Buku</h2>

<div class="book-grid">

<?php
while($row=$buku->fetch_assoc()){
?>

<div class="book-card">

<div class="book-cover">
<img src="/perpustakaan/public/uploads/<?php echo $row['cover']; ?>" alt="cover">
</div>

<div class="book-info">

<h3><?php echo $row['judul']; ?></h3>

<p class="author">
<?php echo $row['pengarang']; ?>
</p>

<p class="publisher">
<?php echo $row['penerbit']; ?> • <?php echo $row['tahun']; ?>
</p>

<p class="stock">
Stok : <b><?php echo $row['stok']; ?></b>
</p>

<?php if($row['stok'] > 0){ ?>

<a class="btn-pinjam"
href="index.php?page=form_pinjam&id=<?php echo $row['id_buku']; ?>">
Pinjam Buku
</a>

<?php } else { ?>

<span class="stok-habis">
Stok Habis
</span>

<?php } ?>

</div>

</div>

<?php } ?>

</div>

</div>


</div>

</div>

</body>
</html>