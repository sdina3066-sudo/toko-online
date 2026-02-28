<?php
include 'koneksi.php';

$nidn     = $_POST['nidn'];
$nama     = $_POST['nama'];
$jabatan  = $_POST['jabatan'];

$input = mysqli_query($koneksi, "INSERT INTO dosen (nidn, nama, jabatan) 
                                VALUES('$nidn', '$nama', '$jabatan')") 
                                or die(mysqli_error($koneksi));

if($input){
    echo "<script>
            alert('Data Dosen Berhasil Disimpan');
            window.location.href = 'dosen.php';
          </script>";
} else {
    echo "<script>
            alert('Gagal Menyimpan Data Dosen');
            window.location.href = 'dosen.php';
          </script>";
}
?>
