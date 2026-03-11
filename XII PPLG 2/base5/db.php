<?php
$db = mysqli_connect(
    "localhost", // hostingname
    "root",      // username
    "",          // password
    "xii_pplg2"  // db name
);

// Cek koneksi
if (!$db) {
    die("Koneksi gagal: " . mysqli_connect_error());
}

var_dump($db);
?>
