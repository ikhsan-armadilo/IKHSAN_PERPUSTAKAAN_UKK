<?php

class Buku {

private $conn;
private $table="buku";

public function __construct($db){

$this->conn=$db;

}

public function getAll(){

$query="SELECT * FROM ".$this->table;
$result=$this->conn->query($query);

return $result;

}

public function insert($judul,$pengarang,$penerbit,$tahun,$stok){

$query="INSERT INTO buku
(judul,pengarang,penerbit,tahun,stok)
VALUES
('$judul','$pengarang','$penerbit','$tahun','$stok')";

return $this->conn->query($query);

}

}

?>