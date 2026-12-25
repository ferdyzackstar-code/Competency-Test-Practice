<?php

include 'config/koneksi.php';

if (isset($_POST['register'])) {
    $username = $_POST['Username'];
    $password = password_hash($_POST['Password'], PASSWORD_DEFAULT);
    $email = $_POST['Email'];
    $namalengkap = $_POST['NamaLengkap'];
    $alamat = $_POST['Alamat'];

    $query = $pdo->prepare (
        'INSERT INTO gallery_user (Username, Password, Email, NamaLengkap, Alamat) VALUES (?, ?, ?, ?, ?)'
    );

    if ($query->execute([$username, $password, $email, $namalengkap, $alamat])) {
        echo "<script>alert('Register Successfully!');window.location='login.php';</script>";
    } else {
        echo "<script>alert('Register Failed!');window.location='register.php';</script>";
    }
}

?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - Web Gallery</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <div class="container">
        <h2 class="text-center">Register Page</h2>
        <form action="" method="POST">
            <div class="form-group">
                <label for="">Username</label>
                <input type="text" name="Username" class="form-control" required>
            </div>
            <div class="form-group">
                <label for="">Password</label>
                <input type="password" name="Password" class="form-control" required>
            </div>
            <div class="form-group">
                <label for="">Email</label>
                <input type="email" name="Email" class="form-control" required>
            </div>
            <div class="form-group">
                <label for="">NamaLengkap</label>
                <input type="text" name="NamaLengkap" class="form-control" required>
            </div>
            <div class="form-group">
                <label for="">Alamat</label>
                <textarea name="Alamat" id="" class="form-control" required></textarea>
            </div>
            <button class="btn" name="register" type="submit">Register</button>
        </form>
        <p class="text-center">Already have an account? <a href="login.php">Login here!</a></p>
    </div>
</body>
</html>