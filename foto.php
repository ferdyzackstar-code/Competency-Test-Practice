<?php

include 'config/koneksi.php';
session_start();

if (!isset($_SESSION['userid'])) {
    header ('Location: login.php');
    exit;
}

$userid = $_SESSION['userid'];

if (isset($_POST['tambah_foto'])) {
    $judulfoto = $_POST['JudulFoto'];
    $deskripsifoto = $_POST['DeskripsiFoto'];
    $tanggalunggah = date ('Y-m-d');
    $albumid = $_POST['AlbumID'];

    $foto = $_FILES['LokasiFile']['name'];
    $tmp = $_FILES['LokasiFile']['tmp_name'];
    $namafoto = rand() . '-' . $foto;
    $lokasifoto = 'assets/img/';

    $albumCheck = $pdo->prepare ('SELECT AlbumID FROM gallery_album WHERE AlbumID = ? AND UserID = ?');
    $albumCheck->execute([$albumid, $userid]);
    $albumResult = $albumCheck->fetch();

    if ($albumResult && move_uploaded_file($tmp, $lokasifoto . $namafoto)) {
        $query = $pdo->prepare('INSERT INTO gallery_foto (JudulFoto, DeskripsiFoto, TanggalUnggah, LokasiFile, AlbumID, UserID) VALUES (?, ?, ?, ?, ?, ?)');
        if ($query->execute([$judulfoto, $deskripsifoto, $tanggalunggah, $namafoto, $albumid, $userid])) {
            echo "<script>alert('Uploaded Successfully!');window.location='foto.php';</script>";
        } else {
            unlink ($lokasifoto . $namafoto);
            echo "<script>alert('Uploaded Failed!');window.location='foto.php';</script>";
        }
    }
}

if (isset($_POST['edit_foto'])) {
    $fotoid = $_POST['FotoID'];
    $judulfoto = $_POST['JudulFoto'];
    $deskripsifoto = $_POST['DeskripsiFoto'];
    $albumid = $_POST['AlbumID'];
    
    $albumCheck = $pdo->prepare ('SELECT AlbumID FROM gallery_album WHERE AlbumID = ? AND UserID = ?');
    $albumCheck->execute([$albumid, $userid]);
    $albumResult = $albumCheck->fetch();

    if ($albumResult) {
        $query = $pdo->prepare ('UPDATE gallery_foto SET JudulFoto = ?, DeskripsiFoto = ?, AlbumID = ? WHERE FotoID = ? AND UserID = ?');
        if ($query->execute([$judulfoto, $deskripsifoto, $albumid, $fotoid, $userid])) {
            echo "<script>alert('Updated Successfully!');window.location='foto.php';</script>";
        } else {
            echo "<script>alert('Updated Failed!');window.location='foto.php';</script>";
        }
    }
}

if (isset($_GET['hapus'])) {
    $fotoid = $_GET['hapus'];
    $lokasiCheck = $pdo->prepare('SELECT LokasiFile FROM gallery_foto WHERE FotoID = ? AND UserID = ?');
    $lokasiCheck->execute([$fotoid, $userid]);
    $lokasiResult = $lokasiCheck->fetch();

    if ($lokasiResult) {
        $namafile = $lokasiResult['LokasiFile'];

        if (is_file('assets/img/' . $namafile)) {
            unlink ('assets/img/' .$namafile);
        }

        $query = $pdo->prepare('DELETE FROM gallery_foto WHERE FotoID = ? AND UserID = ?');
        if ($query->execute([$fotoid, $userid])) {
            echo "<script>alert('Deleted Successfully!');window.location='foto.php';</script>";
        } else {
            echo "<script>alert('Deleted Failed!');window.location='foto.php';</script>";
        }
    }
}

if (isset($_GET['edit'])) {
    $fotoid = filter_input(INPUT_GET, 'edit', FILTER_VALIDATE_INT);
    if (!$fotoid) {
        header('Location: foto.php');
        exit;
    }

    $editCheck = $pdo->prepare('SELECT * FROM gallery_foto WHERE FotoID = ? AND UserID = ?');
    $editCheck->execute([$fotoid, $userid]);
    $editResult = $editCheck->fetch();

    if (!$editResult) {
        header('Location: foto.php');
        exit;
    }
}

?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Photos - Web Gallery</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <div class="navbar">
        <a href="index.php">Home</a>
        <a href="album.php">My Albums</a>
        <a href="foto.php">My Photos</a>
        <a href="logout.php" class="right">Logout</a>
    </div>
    <div class="container" style="max-width: 800px;">
        <?php if (isset($_GET['edit'])) { ?>
            <form action="" method="POST">
                <input type="hidden" name="FotoID" value="<?= $editResult['FotoID'] ?>">
                <div class="form-group">
                    <label for="">Photo Name</label>
                    <input type="text" name="JudulFoto" class="form-control" value="<?= $editResult['JudulFoto'] ?>" required>
                </div>
                <div class="form-group">
                    <label for="">Photo Descriptions</label>
                    <textarea name="DeskripsiFoto" class="form-control" required id=""><?= $editResult['DeskripsiFoto'] ?></textarea>
                </div>
                <div class="form-group">
                    <label for="">Change Albums</label>
                    <select name="AlbumID" id="" class="form-control" required>
                        <?php 
                            $sql = $pdo->prepare('SELECT * FROM gallery_album WHERE UserID = ?');
                            $sql->execute([$userid]);
                            while ($album = $sql->fetch()) {
                                $selected = ($album['AlbumID'] == $editResult['AlbumID']) ? 'selected' : '';
                        ?>
                        <option value="<?= $album['AlbumID'] ?>" <?= $selected ?>>
                            <?= $album['NamaAlbum']; ?>
                        </option>
                        <?php } ?>
                    </select>
                </div>
                <button class="btn" type="submit" name="edit_foto" style="background-color: orange;">Update Photo</button>
                <a href="foto.php" class="btn" style="display: inline-block; margin-top: 10px; text-align: center; background-color: gray;">Cancel</a>
            </form>
        <?php } else { ?>
            <form action="" method="POST" enctype="multipart/form-data">
                <div class="form-group">
                    <label for="">Photo Name</label>
                    <input type="text" name="JudulFoto" class="form-control" required>
                </div>
                <div class="form-group">
                    <label for="">Photo Descriptions</label>
                    <textarea name="DeskripsiFoto" class="form-control" required id=""></textarea>
                </div>
                <div class="form-group">
                    <label for="">Photo Albums</label>
                    <select name="AlbumID" id="" class="form-control" required>
                        <option value="">-- Select Albums --</option>
                        <?php 
                            $sql = $pdo->prepare('SELECT * FROM gallery_album WHERE UserID = ?');
                            $sql->execute([$userid]);
                            while ($album = $sql->fetch()) {
                        ?>
                        <option value="<?= $album['AlbumID'] ?>">
                            <?= $album['NamaAlbum']; ?>
                        </option>
                        <?php } ?>
                    </select>
                </div>
                <div class="form-group">
                    <label for="">Photo File</label>
                    <input type="file" name="LokasiFile" accept="image/*" class="form-control" required>
                </div>
                <button class="btn" type="submit" name="tambah_foto">Create Photo</button>
            </form>
        <?php } ?>
        <hr style="margin: 30px;">
        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Photo</th>
                    <th>Title</th>
                    <th>Description</th>
                    <th>Album Name</th>
                    <th>Date</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php 
                $no = 1;
                $sql = $pdo->prepare(
                    "SELECT gallery_foto.*, gallery_album.NamaAlbum
                    FROM gallery_foto
                    INNER JOIN gallery_album
                    ON gallery_foto.AlbumID = gallery_album.AlbumID
                    WHERE gallery_foto.UserID = ?"
                );
                $sql->execute([$userid]);       
                while ($data = $sql->fetch()) {
                ?>
                <tr>
                    <td><?= $no++ ?></td>
                    <td><img src="assets/img/<?= $data['LokasiFile'] ?>" alt="" width="100" style="border-radius: 4px;"></td>
                    <td><?= $data['JudulFoto'] ?></td>
                    <td><?= $data['DeskripsiFoto'] ?></td>
                    <td><?= $data['NamaAlbum'] ?></td>
                    <td><?= $data['TanggalUnggah'] ?></td>
                    <td>
                        <a href="?edit=<?= $data['FotoID'] ?>" style="color: orange; font-weight: bold;">Edit</a>
                        <a href="?hapus=<?= $data['FotoID'] ?>" onclick="return confirm('Are you sure to delete this photo?')" style="color: red; font-weight: bold;">Delete</a>
                    </td>
                </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>
</body>
</html>