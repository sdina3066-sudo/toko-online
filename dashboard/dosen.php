<?php
include 'koneksi.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="admin.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">

    <title>Daftar Dosen</title>

    <style>
        .nav-link:hover {
            background-color: gold;
            color: white !important;
        }
        .navbar i {
            color: white !important;
        }
    </style>
</head>
<body>

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg navbar-dark bg-dark fixed-top">
    <div class="container-fluid">
        <a class="navbar-brand text-white" href="dashboard.php">SELAMAT DATANG ADMIN</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
         <div class="collapse navbar-collapse" id="navbarSupportedContent">
        <div class="ms-auto d-flex align-items-center">
          <div class="icon">
            <i class="fas fa-envelope-square me-3"></i>
            <i class="fas fa-bell-slash me-3"></i>
            <i class="fas fa-user-circle me-3"></i> <!-- Profil User Icon -->
            <a href="logout.php" class="text-black ms-3" title="Logout">
              <i class="fas fa-sign-out-alt me-3"></i>
            </a>
          </div>
    </div>
</nav>

<div class="row g-0 mt-5">
    <!-- SIDEBAR -->
    <div class="col-md-2 bg-dark pt-4 min-vh-100">
        <ul class="nav flex-column ms-3 mb-5">
            <li class="nav-item">
                <a class="nav-link text-white" href="dashboard.php">
                    <i class="fas fa-tachometer-alt me-2"></i>Dashboard
                </a><hr class="bg-secondary">
            </li>

            <li class="nav-item">
                <a class="nav-link text-white" href="mahasiswa.php">
                    <i class="fas fa-user-graduate me-2"></i>Daftar Mahasiswa
                </a><hr class="bg-secondary">
            </li>

            <li class="nav-item">
                <a class="nav-link text-white active" href="dosen.php">
                    <i class="fas fa-chalkboard-teacher me-2"></i>Daftar Dosen
                </a><hr class="bg-secondary">
            </li>

            <li class="nav-item">
                <a class="nav-link text-white" href="pegawai.php">
                    <i class="fas fa-users me-2"></i>Daftar Pegawai
                </a><hr class="bg-secondary">
            </li>

            <li class="nav-item">
                <a class="nav-link text-white" href="calon_mahasiswa.php">
                    <i class="fas fa-users me-2"></i>Daftar calon mahasiswa
                </a><hr class="bg-secondary">
            </li>
        </ul>
    </div>

    <!-- MAIN CONTENT -->
    <div class="col-md-10 p-5 pt-2">

        <h3><i class="fas fa-chalkboard-teacher me-2"></i>Daftar Dosen</h3>
        <hr>

        <!-- TOMBOL TAMBAH -->
        <button type="button" class="btn btn-primary mb-3" data-bs-toggle="modal" data-bs-target="#tambahDataModal">
            <i class="fas fa-plus-circle me-2"></i> TAMBAH DATA DOSEN
        </button>

        <!-- MODAL TAMBAH -->
        <div class="modal fade" id="tambahDataModal">
            <div class="modal-dialog">
                <div class="modal-content">

                    <div class="modal-header">
                        <h5 class="modal-title">Tambah Data Dosen</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>

                    <div class="modal-body">
                        <form action="tambah_dosen.php" method="POST">
                            <div class="mb-3">
                                <label>NIDN</label>
                                <input type="text" name="nidn" class="form-control" required>
                            </div>

                            <div class="mb-3">
                                <label>Nama</label>
                                <input type="text" name="nama" class="form-control" required>
                            </div>

                            <div class="mb-3">
                                <label>Jabatan</label>
                                <input type="text" name="jabatan" class="form-control" required>
                            </div>

                            <button type="submit" class="btn btn-primary">Simpan</button>
                        </form>
                    </div>

                </div>
            </div>
        </div>

        <!-- TABEL -->
        <table class="table table-striped table-bordered">
            <thead>
                <tr>
                    <th>NO</th>
                    <th>NIDN</th>
                    <th>NAMA DOSEN</th>
                    <th>JABATAN</th>
                    <th>AKSI</th>
                </tr>
            </thead>

            <tbody>
            <?php
            $query = mysqli_query($koneksi, "SELECT * FROM dosen");
            $no = 1;
            while ($data = mysqli_fetch_assoc($query)) {
            ?>
                <tr>
                    <td><?= $no++; ?></td>
                    <td><?= $data['nidn']; ?></td>
                    <td><?= $data['nama']; ?></td>
                    <td><?= $data['jabatan']; ?></td>

                    <td>
                      <button class="btn btn-warning btn-sm me-1 edit-button"
                              data-bs-toggle="modal"
                              data-bs-target="#editDataModal"
                              data-nidn="<?= $data['nidn']; ?>"
                              data-nama="<?= $data['nama']; ?>"
                              data-jabatan="<?= $data['jabatan']; ?>">
                        <i class="fas fa-edit"></i> Edit
                      </button>
                     <a href="hapus_dosen.php?nidn=<?= $data['nidn']; ?>" 
                        class="btn btn-danger btn-sm"
                        onclick="return confirm('Apakah Anda yakin ingin menghapus data ini?');">
                        <i class="fas fa-trash-alt"></i> Hapus
                     </a>
                    </td>
                </tr>
            <?php
            } 
            ?>
            </tbody>
        </table>

    </div>
</div>

<!-- MODAL EDIT DATA -->
<div class="modal fade" id="editDataModal" tabindex="-1" aria-labelledby="editDataLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="editDataLabel">Edit Data Dosen</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form action="ubah_dosen.php" method="POST">
                    <input type="hidden" id="edit-nidn" name="nidn">
                    
                    <div class="mb-3">
                        <label for="edit-nama" class="form-label">Nama Dosen</label>
                        <input type="text" class="form-control" id="edit-nama" name="nama" required>
                    </div>
                    
                    <div class="mb-3">
                        <label for="edit-jabatan" class="form-label">Jabatan</label>
                        <input type="text" class="form-control" id="edit-jabatan" name="jabatan" required>
                    </div>
                    
                    <button type="submit" class="btn btn-primary">Update</button>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>

<!-- Script untuk Modal Edit -->
<script>
document.addEventListener('DOMContentLoaded', function () {
    const editButtons = document.querySelectorAll('.edit-button');
    
    editButtons.forEach(button => {
        button.addEventListener('click', function () {
            const nidn = this.getAttribute('data-nidn');
            const nama = this.getAttribute('data-nama');
            const jabatan = this.getAttribute('data-jabatan');
            
            document.getElementById('edit-nidn').value = nidn;
            document.getElementById('edit-nama').value = nama;
            document.getElementById('edit-jabatan').value = jabatan;
        });
    });
});
</script>

</body>
</html>