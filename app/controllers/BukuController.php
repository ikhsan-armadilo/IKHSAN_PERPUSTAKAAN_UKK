<?php

require_once "../config/database.php";
require_once "../app/models/Buku.php";

class BukuController{

public function index(){

$db = new Database();
$conn = $db->connect();

$buku = new Buku($conn);

$data = $buku->getAll();

include "../app/views/buku/index.php";

}

public function tambah(){

include "../app/views/buku/tambah.php";

}

}

?>