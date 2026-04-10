<?php
require_once __DIR__ . "/../../../config/database.php";
$db = new Database();
$conn = $db->connect();

if(isset($_POST['submit'])){

    $judul = $_POST['judul'];
    $pengarang = $_POST['pengarang'];
    $penerbit = $_POST['penerbit'];
    $tahun = $_POST['tahun'];
    $stok = $_POST['stok'];

    // upload cover
    $cover = $_FILES['cover']['name'];
    $tmp = $_FILES['cover']['tmp_name'];

    $folder = "uploads/";
    move_uploaded_file($tmp, $folder.$cover);

    $query = "INSERT INTO buku 
    (judul,pengarang,penerbit,tahun,stok,cover)
    VALUES ('$judul','$pengarang','$penerbit','$tahun','$stok','$cover')";

    mysqli_query($conn,$query);

    echo "<script>alert('Berhasil tambah buku');location='index.php?page=data_buku';</script>";
}
?>


<h2>Tambah Buku</h2>

<form method="POST" enctype="multipart/form-data">

<input type="text" name="judul" placeholder="Judul" required><br>
<input type="text" name="pengarang" placeholder="Pengarang" required><br>
<input type="text" name="penerbit" placeholder="Penerbit" required><br>
<input type="number" name="tahun" placeholder="Tahun" required><br>
<input type="number" name="stok" placeholder="Stok" required><br>

<input type="file" name="cover" required><br><br>

<button name="submit">Simpan</button>

</form>