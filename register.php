<?php

include 'config/koneksi.php';

if (isset($_POST['register'])) {
    $username = $_POST['Username'];
    $password = password_hash($_POST['Password'], PASSWORD_DEFAULT);
    $email = $_POST['Email'];
    $namalengkap = $_POST['NamaLengkap'];
    $alamat = $_POST['Alamat'];

    $query = $pdo->prepare(
        "INSERT INTO gallery_user (Username, Password, Email, NamaLengkap, Alamat) VALUES (?, ?, ?, ?, ?)"
    );

    if ($query->execute([$username, $password, $email, $namalengkap, $alamat])) {
        echo "<script>alert('Registrasi Berhasil!'); window.location='login.php';</script>";
    } else {
        echo "<script>alert('Registrasi Gagal!'); window.location='register.php';</script>";
    }
}

?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registrasi - Web Gallery</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <div class="container">
        <h2 class="text-center">Registrasi User</h2>
        <form action="" method="POST">
            <div class="form-group">
                <label for="">Username</label>
                <input type="text" name="Username" id="" required class="form-control">
            </div>
            <div class="form-group">
                <label for="">Password</label>
                <input type="password" name="Password" id="" required class="form-control">
            </div>
            <div class="form-group">
                <label for="">Email</label>
                <input type="email" name="Email" id="" required class="form-control">
            </div>
            <div class="form-group">
                <label for="">Nama Lengkap</label>
                <input type="text" name="NamaLengkap" id="" required class="form-control">
            </div>
            <div class="form-group">
                <label for="">Alamat</label>
                <textarea name="Alamat" id="" class="form-control"></textarea>
            </div>
            <button class="btn" type="submit" name="register">Daftar</button>
        </form>
        <p class="text-center">Sudah punya akun? <a href="login.php">Login Disini!</a></p>
    </div>
</body>
</html>