<?php
session_start();
include 'koneksi.php';

header('Content-Type: application/json');

// Cek apakah user sudah login
if (!isset($_SESSION['username'])) {
    echo json_encode(['success' => false, 'message' => 'Anda belum login']);
    exit();
}

// Cek apakah ada data gambar yang dikirim
if (!isset($_POST['image']) || !isset($_POST['username'])) {
    echo json_encode(['success' => false, 'message' => 'Data tidak lengkap']);
    exit();
}

$username = $_POST['username'];
$imageData = $_POST['image'];

// Decode base64 image
$imageData = str_replace('data:image/jpeg;base64,', '', $imageData);
$imageData = str_replace(' ', '+', $imageData);
$decodedImage = base64_decode($imageData);

// Buat folder untuk menyimpan foto jika belum ada
$uploadDir = 'uploads/absensi/';
if (!file_exists($uploadDir)) {
    mkdir($uploadDir, 0777, true);
}

// Buat nama file unik
$fileName = $username . '_' . date('Y-m-d_H-i-s') . '.jpg';
$filePath = $uploadDir . $fileName;

// Simpan gambar ke server
if (file_put_contents($filePath, $decodedImage)) {
    
    // Simpan data ke database
    $tanggal = date('Y-m-d');
    $waktu = date('H:i:s');
    
    // Query untuk menyimpan absensi
    $query = "INSERT INTO absensi (username, tanggal, waktu, foto, status) 
              VALUES ('$username', '$tanggal', '$waktu', '$filePath', 'hadir')";
    
    if (mysqli_query($koneksi, $query)) {
        echo json_encode([
            'success' => true, 
            'message' => 'Absensi berhasil disimpan',
            'data' => [
                'tanggal' => $tanggal,
                'waktu' => $waktu,
                'foto' => $filePath
            ]
        ]);
    } else {
        // Hapus file jika gagal insert ke database
        unlink($filePath);
        echo json_encode([
            'success' => false, 
            'message' => 'Gagal menyimpan ke database: ' . mysqli_error($koneksi)
        ]);
    }
} else {
    echo json_encode([
        'success' => false, 
        'message' => 'Gagal menyimpan gambar'
    ]);
}
?>