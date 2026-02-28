<?php
// Include database connection file
include 'koneksi.php';
    $nidn = $_POST['nidn'];
    $nama = $_POST['nama'];
    $jabatan = $_POST['jabatan'];
    $result = mysqli_query($koneksi, "UPDATE dosen SET nama='$nama',jabatan='$jabatan' WHERE nidn='$nidn'");
    // Redirect to homepage to display updated user in list
    header("Location: dosen.php");
?>