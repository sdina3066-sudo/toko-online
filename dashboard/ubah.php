<?php
include 'koneksi.php';
$nis = $_POST['nis'];
$nama = $_POST['nama'];
$jk = $_POST['jk'];
$telepon = $_POST['telepon'];
$alamat = $_POST['alamat'];

if (isset($_FILES['foto']['name']) && $_FILES['foto']['name'] != '') {
    $foto = $_FILES['foto']['name'];
    $targetFoto = "uploads/" . basename($foto);
    
    if (move_uploaded_file($_FILES['foto']['tmp_name'], $targetFoto)) {
        $queryFoto = mysqli_query($koneksi, "SELECT foto FROM calon_mhs WHERE nis = '$nis'");
        $oldFoto = mysqli_fetch_assoc($queryFoto)['foto'];
        if ($oldFoto && file_exists("uploads/$oldFoto")) {
            unlink("uploads/$oldFoto");
        }
    } else {
        echo "Gagal mengupload foto.";
        exit;
    }
} else {
    $queryFoto = mysqli_query($koneksi, "SELECT foto FROM calon_mhs WHERE nis = '$nis'");
    $foto = mysqli_fetch_assoc($queryFoto)['foto'];
}

if (isset($_FILES['file_pendukung']['name']) && $_FILES['file_pendukung']['name'] != '') {
    $filePendukung = $_FILES['file_pendukung']['name'];
    $targetFilePendukung = "uploads/" . basename($filePendukung);
    
    if (move_uploaded_file($_FILES['file_pendukung']['tmp_name'], $targetFilePendukung)) {
        $queryFilePendukung = mysqli_query($koneksi, "SELECT file_pendukung FROM calon_mhs WHERE nis = '$nis'");
        $oldFilePendukung = mysqli_fetch_assoc($queryFilePendukung)['file_pendukung'];
        if ($oldFilePendukung && file_exists("uploads/$oldFilePendukung")) {
            unlink("uploads/$oldFilePendukung");
        }
    } else {
        echo "Gagal mengupload file pendukung.";
        exit;
    }
} else {
    $queryFilePendukung = mysqli_query($koneksi, "SELECT file_pendukung FROM calon_mhs WHERE nis = '$nis'");
    $filePendukung = mysqli_fetch_assoc($queryFilePendukung)['file_pendukung'];
}

$queryUpdate = "UPDATE calon_mhs SET
    nama = '$nama',
    jk = '$jk',
    telepon = '$telepon',
    alamat = '$alamat',
    foto = '$foto',
    file_pendukung = '$filePendukung'
    WHERE nis = '$nis'";

if (mysqli_query($koneksi, $queryUpdate)) {
    echo "<script>alert('Data berhasil diperbaharui.'); window.location='calon_mahasiswa.php';</script>";
} else {
    echo "Gagal memperbaruai data: " . mysqli_error($koneksi);
}
?>