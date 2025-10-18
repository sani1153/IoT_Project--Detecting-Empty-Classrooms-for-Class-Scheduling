<?php include "koneksi.php";
    $sql = mysqli_query($konek, "select * from status");
    $data = mysqli_fetch_array($sql);
    $mode_kelas = $data['mode'];
    
    $mode ="";
    if($mode_kelas==1)
        $mode = "Gunakan Kelas";
    else if($mode_kelas==2)
        $mode = "Kosongkan Kelas";

    $baca_kartu = mysqli_query($konek, "select * from tmprfid");
    $data_kartu = mysqli_fetch_array($baca_kartu);
    $nokartu = $data_kartu['nokartu'];

    echo '<html>';
    echo '<head>';
    echo '<style>';
    echo 'body {';
    echo 'background-image: url(images/a.jpeg);'; 
    echo 'background-position: center; background-size: cover;';
    echo '}';
    echo '</style>';
    echo '</head>';
    echo '<body>';
    echo '</body>';
    echo '</html>';
    
?>

<div class="container-fluid" style="text-align: center; color:ghostwhite">
    <?php 
    if($nokartu==""){ ?>
        <h3>Mode : <?php echo $mode; ?></h3>
        <h2><strong>Dekatkan Keycahin pada Scanner</strong> </h2> <br>
        <img src="images/logo.png" style="width: 200px"> <br><br>
        <img src="images/animasi2.gif">
    <?php } 
    
    else {
        $cari_kelas = mysqli_query($konek, 
        "select * from kelas where nokartu = '$nokartu'");
        $jumlah_data = mysqli_num_rows($cari_kelas);

        if($jumlah_data==0)
            echo "<h1><strong><br><br>Maaf! <br><br>Kartu Tidak Dikenali</strong></h1>";
                    
        else 
        {
            $data_kelas = mysqli_fetch_array($cari_kelas);
            $nama = $data_kelas['nama'];

            date_default_timezone_set('Asia/Makassar');
            $tanggal = date('Y-m-d');
            $jam = date('H:i:s');

            $cari_kelas = mysqli_query($konek, "select * from rekap 
                where nokartu='$nokartu' and tanggal='$tanggal'");

            $jumlah_kelas = mysqli_num_rows($cari_kelas);
            if($jumlah_kelas==0)
            {
                echo "<h1><strong><br><br>KELAS $nama <br><br> BERHASIL DIGUNAKAN</strong></h1>";
                mysqli_query($konek, "insert into rekap(nokartu, tanggal, 
                    jam_masuk)values('$nokartu', '$tanggal', '$jam')");
            }
            else
            {
                if($mode_kelas==2){
                    echo "<h1><strong><br><br>KELAS $nama <br><br> TELAH DIKOSONGKAN</strong></h1>";
                    mysqli_query($konek, "delete from rekap where nokartu='$nokartu'");
                }
            }
        }
        mysqli_query($konek, "delete from tmprfid");

    } ?>
</div>