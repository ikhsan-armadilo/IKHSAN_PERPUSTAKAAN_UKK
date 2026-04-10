<?php

class User{

private $conn;
private $table="users";

public function __construct($db){
$this->conn=$db;
}

public function login($username){

$query = "SELECT users.*, anggota.id_anggota
FROM users
LEFT JOIN anggota 
ON users.id_user = anggota.id_user
WHERE users.username='$username'";

$result = $this->conn->query($query);

return $result->fetch_assoc();

}

public function register($nama,$username,$password){

$role="pengguna";

$query="INSERT INTO users(nama,username,password,role)
VALUES('$nama','$username','$password','$role')";

return $this->conn->query($query);

}

}