<?php include "koneksi.php";
    $nokartub = $_GET['nokartu'];
    mysqli_query($konek, "delete from tmprfid");

    $simpan = mysqli_query($konek, "insert 
        into tmprfid(nokartu)values('$nokartub')");
    if($simpan)
        echo "Berhasil";
    else
        echo "Gagal";
?>