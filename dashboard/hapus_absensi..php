<?php
include 'koneksi.php';

if (isset($_GET['id'])) {
    $id = mysqli_real_escape_string($koneksi, $_GET['id']);
    
    $query = "DELETE FROM absensi WHERE id = '$id'";
    
    if (mysqli_query($koneksi, $query)) {
        echo "<script>
                alert('Data absensi berhasil dihapus!');
                window.location.href = 'absensi.php';
              </script>";
    } else {
        echo "<script>
                alert('Gagal menghapus data absensi: " . mysqli_error($koneksi) . "');
                window.location.href = 'absensi.php';
              </script>";
    }
} else {
    header('Location: absensi.php');
}
?>