<?php
include 'koneksi.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nim = mysqli_real_escape_string($koneksi, $_POST['nim']);
    $mata_kuliah = mysqli_real_escape_string($koneksi, $_POST['mata_kuliah']);
    $tanggal = mysqli_real_escape_string($koneksi, $_POST['tanggal']);
    $status = mysqli_real_escape_string($koneksi, $_POST['status']);
    $keterangan = mysqli_real_escape_string($koneksi, $_POST['keterangan']);

    // Cek apakah absensi sudah ada untuk mahasiswa, mata kuliah, dan tanggal yang sama
    $cek = mysqli_query($koneksi, "SELECT * FROM absensi 
                                   WHERE nim = '$nim' 
                                   AND mata_kuliah = '$mata_kuliah' 
                                   AND tanggal = '$tanggal'");
    
    if (mysqli_num_rows($cek) > 0) {
        echo "<script>
                alert('Absensi untuk mahasiswa ini pada mata kuliah dan tanggal tersebut sudah ada!');
                window.location.href = 'absensi.php';
              </script>";
    } else {
        $query = "INSERT INTO absensi (nim, mata_kuliah, tanggal, status, keterangan) 
                  VALUES ('$nim', '$mata_kuliah', '$tanggal', '$status', '$keterangan')";
        
        if (mysqli_query($koneksi, $query)) {
            echo "<script>
                    alert('Data absensi berhasil ditambahkan!');
                    window.location.href = 'absensi.php';
                  </script>";
        } else {
            echo "<script>
                    alert('Gagal menambahkan data absensi: " . mysqli_error($koneksi) . "');
                    window.location.href = 'absensi.php';
                  </script>";
        }
    }
} else {
    header('Location: absensi.php');
}
?>