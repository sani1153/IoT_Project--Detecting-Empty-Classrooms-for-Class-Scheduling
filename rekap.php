<!DOCTYPE html>
<html>
    <head>
        <?php include "header.php";?>
        <title>Rekapitulasi</title>
        <style>
            body {
                background-image: url('images/a.jpeg'); 
                background-position: center; background-size: cover;
                }
        </style>
    </head>
    <body>
    <?php include "menu.php";?>

    <div class ="container-fluid" style="text-align:center">
        <h1><strong><font color="yellow">Rekapitulasi</font></strong></h1>
        <table class="table table-bordered">
            <thead>
                <tr style="background-color:ghostwhite; color: black;">
                    <th style="width: 10px; text-align:center">No.</th>
                    <th style="text-align:center">Nama</th>
                    <th style="text-align:center">Tanggal</th>
                    <th style="text-align:center">Sedang Digunakan</th>
                </tr>
            </thead>
            <tbody>
                <?php include "koneksi.php";
                    date_default_timezone_set('Asia/Makassar');
                    $tanggal = date('Y-m-d');
                    
                    $sql = mysqli_query($konek, "select kelas.nama, rekap.tanggal, 
                    rekap.jam_masuk from rekap, kelas where kelas.nokartu=rekap.nokartu 
                    and rekap.tanggal='$tanggal'");

                    $no = 0;
                    while($data = mysqli_fetch_array($sql))
                    {
                        $no++;
                ?>
                <tr>
                    <td bgcolor="white" style="text-align:center"><?php echo $no; ?> </td>
                    <td bgcolor="white" style="text-align:center"><?php echo $data['nama']; ?></td>
                    <td bgcolor="white" style="text-align:center"><?php echo $data['tanggal']; ?></td>
                    <td bgcolor="white" style="text-align:center"><?php echo $data['jam_masuk']; ?></td>
                </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>
    </body>
</html>