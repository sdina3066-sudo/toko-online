<?php
include 'koneksi.php'; // [cite: 91]

if ($_SERVER['REQUEST_METHOD'] == 'POST') { // [cite: 92, 93]
    // Ambil dan bersihkan data input dari form registrasi
    $id_user = mysqli_real_escape_string($koneksi, $_POST['id_user']); // [cite: 94]
    $username = mysqli_real_escape_string($koneksi, $_POST['username']); // [cite: 95]
    $password = $_POST['password']; // [cite: 96]
    $role = mysqli_real_escape_string($koneksi, $_POST['role']); // [cite: 97]
    
    // Hash password sebelum disimpan [cite: 98]
    $hashed_password = password_hash($password, PASSWORD_DEFAULT); // [cite: 99]

    // Query untuk menyimpan data ke tabel user dengan kolom id, username, password, dan role [cite: 100, 101]
    $query = "INSERT INTO user (id, username, password, role) VALUES ('$id_user', '$username', '$hashed_password', '$role')";

    if (mysqli_query($koneksi, $query)) { // [cite: 102]
        echo "<script>alert('Registrasi berhasil!'); window.location='login.php';</script>"; // [cite: 103]
    } else { // [cite: 104]
        echo "<script>alert('Registrasi gagal: " . mysqli_error($koneksi) . "'); window.history.back();</script>"; // [cite: 105, 107]
    }
}
?>