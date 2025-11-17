<?php
$host = "localhost";
$user = "root";
$pass = "";
$db   = "rizkiilham_xii_inventaris";

$conn = mysqli_connect($host, $user, $pass, $db);

if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}
?>
