<?php
include 'database_connection_file';
include 'koneksi.php';
$nim = $_GET['nim'];
$result = mysqli_query($koneksi, "DELETE FROM mahasiswa WHERE nim='$nim'");
header('Location:mahasiswa.php');
?>