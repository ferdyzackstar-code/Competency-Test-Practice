<?php

$host = 'localhost';
$name = 'root';
$pass = '';
$dbname = 'db_galeri';

$dsn = "mysql:host=$host;dbname=$dbname";

try {
    $pdo = new PDO ($dsn, $name, $pass);
    //echo "Connection Successfully!";
} catch (\PDOException $e) {
    die ('Connection Failed: ' . $e->getMessage());
}

?>