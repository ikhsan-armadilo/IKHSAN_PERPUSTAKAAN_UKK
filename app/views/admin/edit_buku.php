<?php
require_once __DIR__ . "/../../../config/database.php";
$db = new Database();
$conn = $db->connect();

$id = $_GET['id'];

// ambil data lama
$data = mysqli_query($conn,"SELECT * FROM buku WHERE id_buku='$id'");
$row = mysqli_fetch_assoc($data);

// proses update
if(isset($_POST['submit'])){

    $judul = $_POST['judul'];
    $pengarang = $_POST['pengarang'];
    $penerbit = $_POST['penerbit'];
    $tahun = $_POST['tahun'];
    $stok = $_POST['stok'];

    $cover_lama = $row['cover'];

    // cek apakah upload cover baru
    if($_FILES['cover']['name'] != ""){

        $cover_baru = $_FILES['cover']['name'];
        $tmp = $_FILES['cover']['tmp_name'];

        $folder = "uploads/";

        // hapus cover lama kalau ada
        if(file_exists($folder.$cover_lama)){
            unlink($folder.$cover_lama);
        }

        // upload cover baru
        move_uploaded_file($tmp, $folder.$cover_baru);

        // update dengan cover baru
        $query = "UPDATE buku SET
        judul='$judul',
        pengarang='$pengarang',
        penerbit='$penerbit',
        tahun='$tahun',
        stok='$stok',
        cover='$cover_baru'
        WHERE id_buku='$id'";

    } else {

        // kalau tidak upload cover baru
        $query = "UPDATE buku SET
        judul='$judul',
        pengarang='$pengarang',
        penerbit='$penerbit',
        tahun='$tahun',
        stok='$stok'
        WHERE id_buku='$id'";
    }

    mysqli_query($conn,$query);

    echo "<script>alert('Data berhasil diupdate');location='index.php?page=data_buku';</script>";
}
?>

<h2>Edit Buku</h2>

<form method="POST" enctype="multipart/form-data">

<input type="text" name="judul" value="<?php echo $row['judul']; ?>" required><br>

<input type="text" name="pengarang" value="<?php echo $row['pengarang']; ?>" required><br>

<input type="text" name="penerbit" value="<?php echo $row['penerbit']; ?>" required><br>

<input type="number" name="tahun" value="<?php echo $row['tahun']; ?>" required><br>

<input type="number" name="stok" value="<?php echo $row['stok']; ?>" required><br>

<p>Cover Saat Ini:</p>
<img src="uploads/<?php echo $row['cover']; ?>" width="100"><br><br>

<p>Ganti Cover (optional):</p>
<input type="file" name="cover"><br><br>

<button name="submit">Update</button>

</form>