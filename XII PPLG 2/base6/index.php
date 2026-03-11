<!-- pengolahan data -->
 <?php
 include 'db.php'; //disertakan

 $data = mysqli_query(
    $db,
    "SELECT * FROM jadwal"
 );
 ?>
 <!-- pengolahan data -->
  <!-- tampilan -->
   <html>
    <head>
        <title>Sayang Sayangku</title>
    </head>
    <body>
        <h1>Daftar Guruku Tersayang</h1>
        <a href="tambah_guru.php">Tambah</a>
        <table border=1>
            <tr>
                <th>No</th>
                <th>Mata Pelajaran</th>
                <th>Nama Guru</th>
                <th>Hari</th>
            </tr> y
        <?php
        foreach($data as $x){
            ?>
            <tr>
                <td><?= $x['no']?></td>
                <td><?= $x['mata_pelajaran']?></td>
                <td><?= $x['nama_guru']?></td>
            </tr>
            <?php 
            // echo $x ['no'];s
            // echo $x a['mata_pelajaran'];
            // echo $x ['nama_guru'];
            // echo $x ['hari'];
        }
        ?>
        </table>
    </body>
    </html>
   <!-- tampilan -->