<?php include "koneksi.php";

$id = $_GET['id'];
$cari = mysqli_query($konek, "select * from kelas where id='$id'");
$hasil = mysqli_fetch_array($cari);

if(isset($_POST['btnSimpan']))
{
    $nokartu = $_POST['nokartu'];
    $nama = $_POST['nama'];
    $keterangan = $_POST['keterangan'];
    $tanggal = $_POST['tanggal'];

    $simpan = mysqli_query($konek, "update kelas set
    nokartu='$nokartu', nama='$nama', keterangan='$keterangan', tanggal='$tanggal' where id='$id'");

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
?>
    <!DOCTYPE html>
<html>
    <head>
        <?php include "header.php";?>
        <title>Tambah Data Kelas</title>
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
        <h3 style="color:yellow">Tambah Data Kelas</h3>
        <form method="POST">
            <div class="form-group">
                <label style="color:white">No.Kartu</label>
                <input type="text" name="nokartu" id="nokartu" placeholder=
                "nomor kartu RFID" class="form-control" style="width: 200px" 
                value="<?php echo $hasil['nokartu']; ?>">
            </div>
            <div class="form-group">
                <label style="color:white">Nama</label>
                <input type="text" name="nama" id="nama" placeholder=
                "nama kelas" class="form-control" style="width: 400px" 
                value="<?php echo $hasil['nama']; ?>">
            </div>
            <div class="form-group">
                <label style="color:white">Keterangan</label>
                <input type="text" name="keterangan" id="keterangan" placeholder=
                "keterangan Acara" class="form-control" style="width: 400px; height:50px" 
                value="<?php echo $hasil['keterangan']; ?>">
            </div>
            <div class="form-group">
                <label style="color:white">Tanggal dan Waktu</label>
                <input type="text" name="tanggal" id="tanggal" placeholder=
                "0000-00-00 00:00:00" class="form-control" style="width: 400px; height:50px" value="<?php echo $hasil['tanggal']; ?>">
            </div>
            <button class="btn btn-primary" name="btnSimpan" 
            id="btnSimpan">Simpan</button>
        </form>
    </div>
    </body>
</html>