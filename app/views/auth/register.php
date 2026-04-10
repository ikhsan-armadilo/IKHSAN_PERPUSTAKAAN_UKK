<!DOCTYPE html>

<html>
<head>

<title>Register Perpustakaan</title>

<link rel="stylesheet" href="/perpustakaan/public/css/login.css">
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">

</head>

<body class="auth-page">

<div class="auth-box">

<h2>Form Registrasi</h2>

<form method="POST" action="index.php?page=proses_register">

<input type="text" name="nama" placeholder="Nama lengkap" required>

<input type="text" name="kelas" placeholder="Kelas" required>

<input type="text" name="alamat" placeholder="Alamat" required>

<input type="text" name="username" placeholder="Masukan Username" required>

<input type="password" name="password" placeholder="Masukan Password" required>

<button type="submit">Daftar</button>

</form>

<p>
Sudah punya akun?
<a href="index.php?page=login">Login sekarang</a>
</p>

</div>

</body>
</html>
