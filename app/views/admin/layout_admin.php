<?php


if(!isset($_SESSION['login']) || $_SESSION['role']!='admin'){
header("Location:index.php?page=login");
exit;
}
?>

<link rel="stylesheet" href="css/admin.css">

<div class="layout">

<!-- SIDEBAR -->
<div class="sidebar">

<h2>📚 PerpusApp</h2>

<ul>

<li>
<a href="index.php?page=dashboard_admin">Dashboard</a>
</li>

<li>
<a href="index.php?page=data_buku">Data Buku</a>
</li>

<li>
<a href="index.php?page=tambah_buku">Tambah Buku</a>
</li>

<li>
<a href="index.php?page=data_anggota">Data Anggota</a>
</li>

<li>
<a href="index.php?page=data_peminjaman">Peminjaman</a>
</li>

<li>
<a href="index.php?page=laporan">Laporan</a>
</li>

<li>
<a href="index.php?page=logout">Logout</a>
</li>

</ul>

</div>


<!-- MAIN -->
<div class="main">

<div class="topbar">

<h1>Dashboard Admin</h1>
<p>Selamat datang <b><?php echo $_SESSION['nama']; ?></b></p>

</div>

<?php

$page = $_GET['page'] ?? 'dashboard_admin';

if($page == "dashboard_admin"){
include "dashboard_admin.php";
}

elseif($page == "data_buku"){
include "data_buku.php";
}

elseif($page == "data_anggota"){
include "data_anggota.php";
}

elseif($page == "data_peminjaman"){
include "data_peminjaman.php";
}

elseif($page == "laporan"){
include "laporan.php";
}

elseif($page == "tambah_buku"){
include "tambah_buku.php";
}

elseif($page == "edit_buku"){
include "edit_buku.php";
}

elseif($page == "hapus_buku"){
include "hapus_buku.php";
}

?>

</div>

</div>