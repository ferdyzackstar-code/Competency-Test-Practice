<?php

session_start();
include 'config/koneksi.php';

if (empty($_SESSION['userid'])) {
    header ('Location: login.php');
    exit;
}

if (isset($_POST['tambah_album'])) {
    $namaalbum = $_POST['NamaAlbum'];
    $deskripsi = $_POST['Deskripsi'];
    $tanggal = date ('Y-m-d');
    $userid = $_SESSION['userid'];

    $query = $pdo->prepare ("INSERT INTO gallery_album (NamaAlbum, Deskripsi, TanggalDibuat, UserID) VALUES (?, ?, ?, ?)");
    if ($query->execute([$namaalbum, $deskripsi, $tanggal, $userid])) {
        echo "<script>alert('Tambah Album Berhasil'); window.location='album.php'</script>";
    } else {
        echo "<script>alert('Tambah Album Gagal'); window.location='album.php'</script>";
    }
}

if (isset($_GET['hapus'])) {
    $albumid = $_GET['hapus'];
    $userid = $_SESSION['userid'];

    $query = $pdo->prepare ("DELETE FROM gallery_album WHERE AlbumID = ? AND UserID = ?");
    if ($query->execute([$albumid, $userid])) {
        echo "<script>alert('Hapus Album Berhasil'); window.location='album.php'</script>";
    } else {
        echo "<script>alert('Hapus Album Gagal'); window.location='album.php'</script>";
    }
}

?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Album - Web Gallery</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <div class="navbar">
        <a href="index.php">Beranda (Gallery)</a>
        <a href="album.php">Kelola Album</a>
        <a href="foto.php">Kelola Foto</a>
        <a href="logout.php" class="right">Logout</a>
    </div>
    <div class="container" style="max-width: 800px;">
        <h2 class="text-center">Kelola Album Saya</h2>
        <form action="" method="POST">
            <div class="form-group">
                <label for="">Nama Album</label>
                <input type="text" name="NamaAlbum" class="form-control" required>
            </div>
            <div class="form-group">
                <label for="">Deskripsi</label>
                <input type="text" name="Deskripsi" class="form-control" required>
            </div>
            <button class="btn" type="submit" name="tambah_album">Tambah Album</button>
        </form>
        <hr style="margin: 30px;">
        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama Album</th>
                    <th>Deskripsi</th>
                    <th>Tanggal Dibuat</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php 
                $no = 1;
                $userid = $_SESSION['userid'];
                $sql = $pdo->prepare ("SELECT * FROM gallery_album WHERE UserID = ?");
                $sql->execute([$userid]);
                while ($data = $sql->fetch()) {
                ?>
                <tr>
                    <td><?= $no++ ?></td>
                    <td><?= $data['NamaAlbum'] ?></td>
                    <td><?= $data['Deskripsi'] ?></td>
                    <td><?= $data['TanggalDibuat'] ?></td>
                    <td>
                        <a href="?hapus <?= $data['AlbumID'] ?>" onclick="return confirm('Yakin ingin menghapus album ini?')">Hapus</a>
                    </td>
                </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>
</body>
</html>