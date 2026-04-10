<?php
session_start();


/* ================= KONEKSI DATABASE ================= */

require "../config/database.php";
$db = new Database();
$conn = $db->connect();

/* ================= ROUTING PAGE ================= */

$page = $_GET['page'] ?? 'login';

switch($page){

/* ================= AUTH ================= */

case 'login':
    require "../app/controllers/LoginController.php";
    $c = new LoginController();
    $c->login();
break;

case 'register':
    require "../app/controllers/LoginController.php";
    $c = new LoginController();
    $c->register();
break;

case 'proses_login':
    require "../app/controllers/LoginController.php";
    $c = new LoginController();
    $c->prosesLogin();
break;

case 'proses_register':
    require "../app/controllers/LoginController.php";
    $c = new LoginController();
    $c->prosesRegister();
break;

case 'logout':
    require "../app/controllers/LoginController.php";
    $c = new LoginController();
    $c->logout();
break;


/* ================= DASHBOARD ================= */

case 'dashboard_admin':

    if(!isset($_SESSION['login'])){
        header("Location:index.php?page=login");
        exit;
    }

    require "../app/controllers/DashboardController.php";
    $c = new DashboardController();
    $c->admin();

break;


case 'dashboard_pengguna':

    if(!isset($_SESSION['id_anggota'])){
        header("Location:index.php?page=login");
        exit;
    }

    include "../app/views/dashboard/dashboard_pengguna.php";

break;


/* ================= PEMINJAMAN ================= */

case 'form_pinjam':

    if(!isset($_SESSION['id_anggota'])){
        header("Location:index.php?page=login");
        exit;
    }

    include "../app/views/peminjaman/form_peminjaman.php";

break;


case 'pinjam':

    if(!isset($_SESSION['id_anggota'])){
        die("User belum login");
    }

    $id_buku = $_GET['id'];
    $id_anggota = $_SESSION['id_anggota'];

    $tanggal_pinjam = date("Y-m-d");
    $tanggal_kembali = date("Y-m-d",strtotime("+7 days"));

    $query = "INSERT INTO peminjaman
    (id_buku,id_anggota,tanggal_pinjam,tanggal_kembali,status,denda)
    VALUES
    ('$id_buku','$id_anggota','$tanggal_pinjam','$tanggal_kembali','dipinjam',0)";

    $conn->query($query);

    $conn->query("UPDATE buku SET stok = stok-1 WHERE id_buku='$id_buku'");

    header("Location:index.php?page=dashboard_pengguna");
    exit;

break;


case 'proses_pinjam':

    if(!isset($_SESSION['id_anggota'])){
        die("User belum login");
    }

    $id_buku = $_POST['id_buku'];
    $id_anggota = $_SESSION['id_anggota'];

    $tanggal_pinjam = date("Y-m-d");
    $tanggal_kembali = date("Y-m-d",strtotime("+7 days"));

    $cek = $conn->query("SELECT stok FROM buku WHERE id_buku='$id_buku'");
    $data = $cek->fetch_assoc();

    if($data['stok'] <= 0){
        echo "Stok buku habis";
        exit;
    }

    $conn->query("INSERT INTO peminjaman
    (id_buku,id_anggota,tanggal_pinjam,tanggal_kembali,status,denda)
    VALUES
    ('$id_buku','$id_anggota','$tanggal_pinjam','$tanggal_kembali','dipinjam',0)");

    $conn->query("UPDATE buku SET stok = stok-1 WHERE id_buku='$id_buku'");

    header("Location:index.php?page=dashboard_pengguna");
    exit;

break;


/* ================= RIWAYAT ================= */

case 'riwayat':

    if(!isset($_SESSION['id_anggota'])){
        header("Location:index.php?page=login");
        exit;
    }

    include "../app/views/dashboard/riwayat.php";

break;


/* ================= PENGEMBALIAN ================= */

case 'kembalikan':

    $id_pinjam = $_GET['id'];

    $data = $conn->query("SELECT * FROM peminjaman WHERE id_pinjam='$id_pinjam'")
            ->fetch_assoc();

    $id_buku = $data['id_buku'];
    $tanggal_kembali = $data['tanggal_kembali'];

    $hari_ini = date("Y-m-d");
    $denda = 0;

    if($hari_ini > $tanggal_kembali){

        $selisih = (strtotime($hari_ini) - strtotime($tanggal_kembali)) / (60*60*24);
        $denda = $selisih * 2000;

    }

    $conn->query("UPDATE peminjaman 
    SET status='kembali', denda='$denda'
    WHERE id_pinjam='$id_pinjam'");

    $conn->query("UPDATE buku 
    SET stok = stok + 1 
    WHERE id_buku='$id_buku'");

    header("Location:index.php?page=riwayat");
    exit;

break;


/* ================= ADMIN ================= */

case 'dashboard_admin':
case 'data_buku':
case 'data_anggota':
case 'data_peminjaman':
case 'laporan':
case 'tambah_buku':
case 'edit_buku':
case 'hapus_buku':

    if(!isset($_SESSION['login']) || $_SESSION['role'] != 'admin'){
        header("Location:index.php?page=login");
        exit;
    }

    include "../app/views/admin/layout_admin.php";

break;


/* ================= DEFAULT ================= */

default:

    require "../app/controllers/LoginController.php";
    $c = new LoginController();
    $c->login();

break;

}