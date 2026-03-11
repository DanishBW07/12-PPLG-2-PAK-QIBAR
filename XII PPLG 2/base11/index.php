<?php include 'fungsi.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <title>Document</title>
</head>
<body>

<h1>Sayur Mayur</h1>

<table border="1"
<tr>
        <th>No</th>
        <th>Sayur</th>
        <th>Aksi</th>
    </tr>

    <?php
    $num = 1;
    foreach (tampil() as $x) {
    ?>
        <tr>
            <td><?= $num; ?></td>
            <td><?= $x['keranjang']; ?></td>
            <td><a href="">Hapus</a></td>
        </tr>
    <?php
        $num++;
    }
    ?>
</table>

</body>
</html>
