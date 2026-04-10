<!DOCTYPE html>
<html>
<head>

<title>Login Perpustakaan</title>

<link rel="stylesheet" href="/perpustakaan/public/css/login.css">
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">

</head>

<body class="auth-page">

<div class="auth-box">

<h2>Login</h2>

<form method="POST" action="index.php?page=proses_login">

<input type="text" name="username" placeholder="Masukan Username" required>

<input type="password" name="password" placeholder="Masukan Password" required>

<button type="submit">Login</button>

</form>

<p>
Belum punya akun?
<a href="index.php?page=register">Daftar sekarang</a>
</p>

</div>

</body>
</html>