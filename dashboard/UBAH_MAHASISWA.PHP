<?php
session_start();
include 'koneksi.php';

// Cek apakah data dikirim melalui metode POST
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    // Ambil dan bersihkan data dari form
    $nim      = trim($_POST['nim']); // NIM digunakan sebagai kunci (WHERE clause)
    $nama     = trim($_POST['nama']);
    $jurusan  = trim($_POST['jurusan']);
    $angkatan = trim($_POST['angkatan']);

    // Validasi dasar
    if (empty($nim) || empty($nama) || empty($jurusan) || empty($angkatan)) {
        header("Location: mahasiswa.php?status=error&pesan=Semua field wajib diisi.");
        exit();
    }

    // Query untuk update data menggunakan Prepared Statement
    $sql = "UPDATE mahasiswa SET nama = ?, jurusan = ?, angkatan = ? WHERE nim = ?";
    $stmt = mysqli_prepare($koneksi, $sql);

    if ($stmt === false) {
        die("Error Prepare: " . mysqli_error($koneksi));
    }

    // Bind parameter: ssis = 3 string, 1 integer (untuk kolom baru) dan 1 string (untuk NIM di WHERE)
    // Jika angkatan disimpan sebagai string, gunakan "ssss"
    mysqli_stmt_bind_param($stmt, "siss", $nama, $jurusan, $angkatan, $nim);

    // Eksekusi statement
    if (mysqli_stmt_execute($stmt)) {
        // Berhasil
        header("Location: mahasiswa.php?status=success&pesan=Data mahasiswa berhasil diubah.");
        exit();
    } else {
        // Gagal
        $error_msg = mysqli_stmt_error($stmt);
        header("Location: mahasiswa.php?status=error&pesan=Gagal mengubah data: " . urlencode($error_msg));
        exit();
    }

    // Tutup statement
    mysqli_stmt_close($stmt);
} else {
    // Jika diakses tanpa POST
    header("Location: mahasiswa.php");
    exit();
}

mysqli_close($koneksi);
?>
<?php
// include database connection file
include "koneksi.php";
$nim = $_POST['nim'];
$nama = $_POST['nama'];
$jurusan = $_POST['jurusan'];
$angkatan = $_POST['angkatan'];
$result = mysqli_query($koneksi, "UPDATE mahasiswa SET nama='$nama',jurusan='$jurusan'
    ,angkatan='$angkatan' WHERE nim='$nim'");
// Redirect user to list
header("Location: mahasiswa.php");
?>