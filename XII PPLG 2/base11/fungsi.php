<?php
function db(){
    $koneksi = mysqli_connect(
        "localhost",
        "root",
        "",
        "XII_PPLG_2"
    );
    var_dump($koneksi);
}

?>