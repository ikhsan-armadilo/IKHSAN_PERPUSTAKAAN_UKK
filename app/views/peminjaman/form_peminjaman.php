<?php
$id_buku = $_GET['id'];
?>

<link rel="stylesheet" href="/perpustakaan/public/css/peminjaman.css">

<div class="konfirmasi-container">

<h2>Konfirmasi Peminjaman Buku</h2>

<form action="index.php?page=proses_pinjam" method="POST">

<input type="hidden" name="id_buku" value="<?php echo $id_buku; ?>">

<div class="info-pinjam">
<p><b>Tanggal Pinjam:</b> <?php echo date("Y-m-d"); ?></p>
<p><b>Tanggal Kembali:</b> <?php echo date("Y-m-d",strtotime("+7 days")); ?></p>
</div>

<div class="btn-group">
<button type="submit" class="btn btn-konfirmasi">Konfirmasi Pinjam</button>

<button type="button" class="btn btn-batal" onclick="history.back()">Batal</button>
</div>

</form>

</div>