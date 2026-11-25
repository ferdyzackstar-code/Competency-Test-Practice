<?php

session_start();
include 'config/koneksi.php';

if (isset($_POST['login'])) {
    $username = $_POST['Username'];
    $password = $_POST['Password'];

    $query = $pdo->prepare (
        "SELECT UserID, Username, Password FROM gallery_user WHERE Username = ? LIMIT 1"
    );

    $query->execute([$username]);
    $data = $query->fetch();

    if ($data && password_verify($password, $data['Password'])) {
        session_regenerate_id(true);
        $_SESSION['userid'] = $data['UserID'];
        $_SESSION['username'] = $data['Username'];
        $_SESSION['status_login'] = true;

        echo "<script>alert('Login Berhasil!'); window.location='index.php';</script>";
    } else {
        echo "<script>alert('Username atau Password Salah!'); window.location='login.php';</script>";
    }
}

?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Web Gallery</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <div class="container">
        <h2 class="text-center">Login User</h2>
        <form action="" method="POST">
            <div class="form-group">
                <label for="">Username</label>
                <input type="text" name="Username" id="" required class="form-control">
            </div>
            <div class="form-group">
                <label for="">Password</label>
                <input type="password" name="Password" id="" required class="form-control">
            </div>
            <button class="btn" type="submit" name="login">Login</button>
        </form>
        <p class="text-center">Belum punya akun? <a href="register.php">Register Disini!</a></p>
    </div>
</body>
</html>