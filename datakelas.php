<!DOCTYPE html>
<html>
    <head>
        <?php include "header.php";?>
        <title>Data Kelas</title>
        <style>
            body {
                background-image: url('images/a.jpeg'); 
                background-position: center; background-size: cover;
                }
        </style>
    </head>
    <body>
    <?php include "menu.php";?>

    <div class ="container-fluid" style="text-align: center">
        <h1><strong><font color="yellow">Data Kelas</font></strong></h1>
        <table class="table table-bordered" >
            <thead>
            <tr style="background-color:ghostwhite; color: black;">
                <th style="width:10px; text-align: center">No.</th>
                <th style="width:500px; text-align: center">No. Kartu</th>
                <th style="width:300px; text-align: center">Nama Kelas</th>
                <th style="width:300px; text-align: center">Keterangan Acara</th>
                <th style="width:300px; text-align: center">Tanggal dan Waktu Acara</th>
                <th style="width:200px; text-align: center">Aksi</th>
            </tr>
            </thead>
            <tbody>

            <?php 
                
                include "koneksi.php";
                $sql = mysqli_query($konek, "select * from kelas");
                $no = 0;
                while($data = mysqli_fetch_array($sql))
                {
                    $no++;
                
            ?>
                <tr>
                    <td bgcolor="white" style="text-align:center"> <?php echo $no; ?> </td>
                    <td bgcolor="white" style="text-align:center"> <?php echo $data['nokartu']; ?> </td>
                    <td bgcolor="white" style="text-align:center"> <?php echo $data['nama']; ?> </td>
                    <td bgcolor="white" style="text-align:center"> <?php echo $data['keterangan']; ?> </td>
                    <td bgcolor="white" style="text-align:center"> <?php echo $data['tanggal']; ?> </td>
                    <td bgcolor="white" style="text-align:center"> 
                        <a href="edit.php?id=<?php echo $data['id']; ?>">
                        Edit</a> | <a href="hapus.php?id=<?php echo $data[
                            'id']; ?>">Hapus</a>
                    </td>
                </tr>
                <?php } ?>
            </tbody>
        </table>
        <a href="tambah.php"><button class="btn btn-primary"> 
            Tambah Data Kelas
        </button></a>
    </div>
    </body>
</html>