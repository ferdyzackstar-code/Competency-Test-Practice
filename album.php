<?php

include 'config/koneksi.php';
session_start();

if (!isset($_SESSION['userid'])) {
    header ('Location: login.php');
    exit;
}

if (isset($_POST['create_album'])) {
    $namaalbum = $_POST['NamaAlbum'];
    $deskripsi = $_POST['Deskripsi'];
    $tanggal = date('Y-m-d');
    $userid = $_SESSION['userid'];

    $query = $pdo->prepare (
        'INSERT INTO gallery_album (NamaAlbum, Deskripsi, TanggalDibuat, UserID) VALUES (?, ?, ?, ?)'
    );

    if ($query->execute([$namaalbum, $deskripsi, $tanggal, $userid])) {
        echo "<script>alert('Created Album Successfully!');window.location='album.php';</script>";
    } else {
        echo "<script>alert('Created Album Failed!');window.location='album.php';</script>";
    }
}

if (isset($_GET['hapus'])) {
    $albumid = $_GET['hapus'];
    $userid = $_SESSION['userid'];

    $query = $pdo->prepare (
        'DELETE FROM gallery_album WHERE AlbumID = ? AND UserID = ?'
    );

    if ($query->execute([$albumid, $userid])) {
        echo "<script>alert('Deleted Album Successfully!');window.location='album.php';</script>";
    } else {
        echo "<script>alert('Deleted Album Failed!');window.location='album.php';</script>";
    }
}

?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Albums - Web Gallery</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <div class="navbar">
        <a href="index.php">Home</a>
        <a href="album.php">My Albums</a>
        <a href="foto.php">My Photos</a>
        <a href="logout" class="right">Logout</a>
    </div>
    <div class="container" style="max-width: 800px;">
        <h2 class="text-center">My Albums</h2>
        <form action="" method="POST">
            <div class="form-group">
                <label for="">Album Name</label>
                <input type="text" name="NamaAlbum" class="form-control" required>
            </div>
            <div class="form-group">
                <label for="">Description</label>
                <input type="text" name="Deskripsi" class="form-control" required>
            </div>
            <button class="btn" type="submit" name="create_album">Create New Album</button>
        </form>
        <hr style="margin: 30px;">
        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Album Name</th>
                    <th>Descriptions</th>
                    <th>Date</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php
                    $no = 1;
                    $userid = $_SESSION['userid'];
                    $sql = $pdo->prepare ('SELECT * FROM gallery_album WHERE UserID = ?');
                    $sql->execute([$userid]);
                    while ($data = $sql->fetch()) {
                ?>
                    <tr>
                        <td><?= $no++ ?></td>
                        <td><?= $data['NamaAlbum'] ?></td>
                        <td><?= $data['Deskripsi'] ?></td>
                        <td><?= $data['TanggalDibuat'] ?></td>
                        <td>
                            <a href="?hapus= <?= $data['AlbumID'] ?>" onclick="return confirm('Are you sure to deleted this album?')">Delete</a>
                        </td>
                    </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>
</body>
</html>