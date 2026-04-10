<?php

require_once "../config/database.php";
require_once "../app/models/User.php";

class LoginController{

/* ================= HALAMAN LOGIN ================= */

public function login(){
include "../app/views/auth/login.php";
}

/* ================= HALAMAN REGISTER ================= */

public function register(){
include "../app/views/auth/register.php";
}

/* ================= PROSES REGISTER ================= */

public function prosesRegister(){

$db = new Database();
$conn = $db->connect();

$user = new User($conn);

$nama     = $_POST['nama'];
$kelas = $_POST['kelas'];
$alamat = $_POST['alamat'];
$username = $_POST['username'];
$password = $_POST['password'];

/* simpan ke tabel users */

$user->register($nama,$username,$password);

/* ambil id_user terakhir */

$id_user = $conn->insert_id;

/* buat data anggota otomatis */

$conn->query("INSERT INTO anggota (id_user,nama,kelas,alamat) 
VALUES ('$id_user','$nama','$kelas','$alamat')");

header("Location:index.php?page=login");
exit;

}

/* ================= PROSES LOGIN ================= */

public function prosesLogin(){

$db = new Database();
$conn = $db->connect();

$user = new User($conn);

$username = $_POST['username'];
$password = $_POST['password'];

$data = $user->login($username);

if($data && $password == $data['password']){

$_SESSION['login'] = true;
$_SESSION['id_user'] = $data['id_user'];
$_SESSION['id_anggota'] = $data['id_anggota'];
$_SESSION['nama'] = $data['nama'];
$_SESSION['role'] = $data['role'];

/* ================= CEK ROLE ================= */

if($data['role'] == "admin"){

header("Location:index.php?page=dashboard_admin");
exit;

}else{

header("Location:index.php?page=dashboard_pengguna");
exit;

}

}else{

echo "Login gagal. Username atau password salah.";

}

}

/* ================= LOGOUT ================= */

public function logout(){

session_destroy();

header("Location:index.php?page=login");
exit;

}

}