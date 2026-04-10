<?php
require_once __DIR__ . "/../../../config/database.php";
$db = new Database();
$conn = $db->connect();

/* ================= TOTAL DATA ================= */

$buku = $conn->query("SELECT COUNT(*) as total FROM buku")->fetch_assoc();
$anggota = $conn->query("SELECT COUNT(*) as total FROM anggota")->fetch_assoc();
$peminjaman = $conn->query("SELECT COUNT(*) as total FROM peminjaman")->fetch_assoc();

/* ================= DATA GRAFIK BATANG ================= */

$grafik = [];

$q = $conn->query("
SELECT MONTH(tanggal_pinjam) as bulan, COUNT(*) as total
FROM peminjaman
GROUP BY MONTH(tanggal_pinjam)
");

while($d = $q->fetch_assoc()){
    $grafik[$d['bulan']] = $d['total'];
}

/* ================= DATA PIE ================= */

$dipinjam = $conn->query("
SELECT COUNT(*) as total 
FROM peminjaman 
WHERE status='dipinjam'
")->fetch_assoc();

$kembali = $conn->query("
SELECT COUNT(*) as total 
FROM peminjaman 
WHERE status='kembali'
")->fetch_assoc();
?>

<div class="dashboard-grid">

<!-- ================= CARD ================= -->

<div class="cards">

<div class="card">
<h3>Total Buku</h3>
<p><?php echo $buku['total']; ?></p>
</div>

<div class="card">
<h3>Total Anggota</h3>
<p><?php echo $anggota['total']; ?></p>
</div>

<div class="card">
<h3>Total Peminjaman</h3>
<p><?php echo $peminjaman['total']; ?></p>
</div>

</div>