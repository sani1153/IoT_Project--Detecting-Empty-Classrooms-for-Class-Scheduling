<?php include "koneksi.php";
$mode = mysqli_query($konek, "select * from status");
$data_mode = mysqli_fetch_array($mode);
$mode_kelas = $data_mode['mode'];

$mode_kelas = $mode_kelas + 1;
if($mode_kelas > 2)
    $mode_kelas = 1;

$simpan = mysqli_query($konek, "update status set mode='$mode_kelas'");
if($simpan)
    echo "Berhasil";
else
    echo "Gagal";
?>