<?php
require_once __DIR__ . "/../../../config/database.php";
$db = new Database();
$conn = $db->connect();

$id = $_GET['id'];

mysqli_query($conn,"DELETE FROM buku WHERE id_buku='$id'");

echo "<script>location='index.php?page=data_buku';</script>";