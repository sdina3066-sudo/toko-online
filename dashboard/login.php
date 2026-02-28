<?php
session_start(); // Memulai session [cite: 112]
include 'koneksi.php'; // Menyertakan koneksi database [cite: 113]

if ($_SERVER['REQUEST_METHOD'] == 'POST') { // Cek apakah permintaan adalah POST [cite: 114]
    // Ambil dan bersihkan data input
    // Perhatikan: Form Anda menggunakan 'user' untuk username dan 'pass' untuk password.
    $username = mysqli_real_escape_string($koneksi, $_POST['user']); // [cite: 115, 117]
    $password = $_POST['pass']; // Password diambil sebelum diverifikasi [cite: 116, 118]
    
    // Query untuk mendapatkan user berdasarkan username (hanya berdasarkan username, tidak perlu password) [cite: 119, 120]
    $query = "SELECT * FROM user WHERE username = '$username'"; 
    $result = mysqli_query($koneksi, $query); // [cite: 121]
    $user = mysqli_fetch_assoc($result); // Ambil data user dalam bentuk array asosiatif [cite: 122]

    // Verifikasi password: Cek apakah user ditemukan DAN password yang diinput cocok dengan hash yang tersimpan
    // Diasumsikan kolom password di DB bernama 'password' dan role bernama 'role'
    if ($user && password_verify($password, $user['password'])) { // [cite: 123]
        // Login Berhasil
        $_SESSION['username'] = $user['username']; // [cite: 124]
        $_SESSION['role'] = $user['role']; // Simpan role di session untuk otorisasi [cite: 125]
        
        header("Location: dashboard.php"); // Arahkan ke dashboard [cite: 125]
        exit(); // [cite: 126]
    } else {
        // Login Gagal
        $error = "Username atau password salah."; // [cite: 129]
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Login</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script> 
</head>
<body>
<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-4">
            <h3 class="text-center">Login</h3>
            <?php if (isset($error)) : ?>
                <div class="alert alert-danger"><?php echo $error; ?></div>
            <?php endif; ?>
            <form method="POST" action="">
                <div class="mb-3">
                    <label class="form-label">Username</label>
                    <input type="text" class="form-control" name="user" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Password</label>
                    <input type="password" class="form-control" name="pass" required>
                </div>
                <button type="submit" class="btn btn-primary w-100">Login</button>
                <p class="mt-3 text-center">Belum punya akun? <a href="#" data-bs-toggle="modal" data-bs-target="#registerModal">Registrasi</a></p>
            </form>
        </div>
    </div>
</div>

<div class="modal fade" id="registerModal" tabindex="-1" aria-labelledby="registerModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <form method="POST" action="register.php">
                <div class="modal-header">
                    <h5 class="modal-title" id="registerModalLabel">Registrasi Akun</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="id_user" class="form-label">ID User</label>
                        <input type="text" class="form-control" id="id_user" name="id_user" required>
                    </div>
                    <div class="mb-3">
                        <label for="username" class="form-label">Username</label>
                        <input type="text" class="form-control" id="username" name="username" required>
                    </div>
                    <div class="mb-3">
                        <label for="password" class="form-label">Password</label>
                        <input type="password" class="form-control" id="password" name="password" required>
                    </div>
                    <div class="mb-3">
                        <label for="role" class="form-label">Role</label>
                        <select class="form-select" id="role" name="role" required>
                            <option value="admin">Admin</option>
                            <option value="mahasiswa">Mahasiswa</option>
                            <option value="dosen">Dosen</option>
                            <option value="pegawai">Pegawai</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                    <button type="submit" class="btn btn-primary">Registrasi</button>
                </div>
            </form>
        </div>
    </div>
</div>
</body>
</html>