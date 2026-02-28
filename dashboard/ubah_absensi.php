<?php
include 'koneksi.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id = mysqli_real_escape_string($koneksi, $_POST['id']);
    $mata_kuliah = mysqli_real_escape_string($koneksi, $_POST['mata_kuliah']);
    $tanggal = mysqli_real_escape_string($koneksi, $_POST['tanggal']);
    $status = mysqli_real_escape_string($koneksi, $_POST['status']);
    $keterangan = mysqli_real_escape_string($koneksi, $_POST['keterangan']);

    $query = "UPDATE absensi 
              SET mata_kuliah = '$mata_kuliah',
                  tanggal = '$tanggal',
                  status = '$status',
                  keterangan = '$keterangan'
              WHERE id = '$id'";
    
    if (mysqli_query($koneksi, $query)) {
        echo "<script>
                alert('Data absensi berhasil diupdate!');
                window.location.href = 'absensi.php';
              </script>";
    } else {
        echo "<script>
                alert('Gagal mengupdate data absensi: " . mysqli_error($koneksi) . "');
                window.location.href = 'absensi.php';
              </script>";
    }
} else {
    header('Location: absensi.php');
}
?>