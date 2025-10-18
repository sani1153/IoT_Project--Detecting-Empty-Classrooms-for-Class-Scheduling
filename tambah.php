<?php include "koneksi.php";

if(isset($_POST['btnSimpan']))
{
    $nokartu = $_POST['nokartu'];
    $nama = $_POST['nama'];
    $keterangan = $_POST['keterangan'];
    $tanggal = $_POST['tanggal'];

    $simpan = mysqli_query($konek, "insert into kelas
    (nokartu, nama, keterangan, tanggal) values('$nokartu', '$nama', '$keterangan', '$tanggal')");

    if($simpan)
    {
        echo "
        <script>
            alert('Tersimpan');
            location.replace('datakelas.php');
        </script>
        ";
    }
    else
    {
        echo "
        <script>
            alert('Gagal Tersimpan');
            location.replace('datakelas.php');
        </script>
        ";
    }

}
    mysqli_query($konek, "delete from tmprfid");
?>
    <!DOCTYPE html>
<html>
    <head>
        <?php include "header.php";?>
        <title>Data Kelas</title>
        
        <script type="text/javascript">
            $(document).ready(function(){
                setInterval(function(){
                    $("#norfid").load('nokartu.php')
                }, 0);
            });
        </script>
        <style>
               body {
                background-image: url('images/a.jpeg'); 
                background-position: center; background-size: cover;
                }
        </style>
    </head>
    <body>
    <?php include "menu.php";?>
    <div class ="container-fluid">
        <h3 style="color:yellow">Tambah Data Kelas<br></h3>
        <form method="POST">
            <div id="norfid"></div>

            <div class="form-group">
                <label style="color:white">Nama</label>
                <input type="text" name="nama" id="nama" placeholder=
                "nama kelas" class="form-control" style="width: 400px">
            </div>
            <div class="form-group">
                <label style="color:white">Keterangan</label>
                <input type="text" name="keterangan" id="keterangan" placeholder=
                "keterangan Acara" class="form-control" style="width: 400px; height:50px">
            </div>
            <div class="form-group">
                <label style="color:white">Tanggal dan Waktu</label>
                <input type="text" name="tanggal" id="tanggal" placeholder=
                "0000-00-00 00:00:00" class="form-control" style="width: 400px; height:50px">
            </div>
            <button class="btn btn-primary" name="btnSimpan" 
            id="btnSimpan">Simpan</button>
        </form>
    </div>
    </body>
</html>