<!DOCTYPE html>
<html>
    <head>
        <?php include "header.php";?>
        <title>Menu Utama</title>
        <style>
            body {
                background-image: url('images/b.jpeg'); background-repeat: repeat-y; 
                background-position: center; background-size: cover;
                }   
            .paragraph{
                font-size: 15px; color:white; text-align: justify;
            }           
        </style>
    </head>
    <body>
    <?php include "menu.php";?>

    <div class ="container-fluid" style="padding-top: 8%; 
    text-align: left; color:whitesmoke; size: 7px;">
        
        <strong><p style="font-family: verdana; font-size: 40px; color:white; text-align: left">
        SISTEM PENDETEKSI KELAS KOSONG</p></strong>
        
        <h3>MENGGUNAKAN KARTU RFID BERBASIS IOT</h3><br><br>
        <p class="paragraph">
            Sistem ini bertujuan untuk memudahkan dan mengefisiensi waktu apabila ada 
            kendala atau<br> perubahan jadwal mata kuliah yang di ajarkan dosen, sehingga 
            di butuhkan kelas yang kosong.<br> Dengan adanya alat yang di hadirkan oleh
            projek ini nantinya dapat membantu mencari kelas kosong<br> tanpa harus turun 
            langsung ke kelas satu persatu. Hanya dengan melihat daftar kelas yang ada di monitor;<br> 
            kelas yang kosong atau sudah digunakan akan tampil secara realtime. 
            Mengusung konsep dari absensi otomatis<br> berbasis IoT menggunakan  sensor RFID  
            terdapat 2 mode yaitu mode gunakan kelas dan mode kosongkan kelas.
        </p>
    </div>
    <?php include "footer.php";?>
    </body>
</html>