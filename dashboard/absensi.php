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

    <title>Absensi Mahasiswa</title>

    <style>
        .nav-link:hover {
            background-color: gold;
            color: white !important;
        }
        .navbar i {
            color: white !important;
        }
        .status-hadir { background-color: #d4edda; }
        .status-izin { background-color: #fff3cd; }
        .status-sakit { background-color: #cce5ff; }
        .status-alpha { background-color: #f8d7da; }
    </style>
</head>
<body>

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg navbar-dark bg-dark fixed-top">
    <div class="container-fluid">
        <a class="navbar-brand text-white" href="dashboard.php">SELAMAT DATANG ADMIN</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggle-icon"></span>
        </button>
         <div class="collapse navbar-collapse" id="navbarSupportedContent">
        <div class="ms-auto d-flex align-items-center">
          <div class="icon">
            <i class="fas fa-envelope-square me-3"></i>
            <i class="fas fa-bell-slash me-3"></i>
            <i class="fas fa-user-circle me-3"></i>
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
                <a class="nav-link text-white active" href="absensi.php">
                    <i class="fas fa-clipboard-check me-2"></i>Absensi Mahasiswa
                </a><hr class="bg-secondary">
            </li>

            <li class="nav-item">
                <a class="nav-link text-white" href="dosen.php">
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

        <h3><i class="fas fa-clipboard-check me-2"></i>Absensi Mahasiswa</h3>
        <hr>

        <!-- FILTER & TOMBOL -->
        <div class="row mb-3">
            <div class="col-md-3">
                <label>Tanggal:</label>
                <input type="date" id="filterTanggal" class="form-control" value="<?= date('Y-m-d'); ?>">
            </div>
            <div class="col-md-3">
                <label>Mata Kuliah:</label>
                <select id="filterMatkul" class="form-control">
                    <option value="">-- Semua --</option>
                    <?php
                    $qMatkul = mysqli_query($koneksi, "SELECT DISTINCT mata_kuliah FROM absensi ORDER BY mata_kuliah");
                    while($matkul = mysqli_fetch_assoc($qMatkul)) {
                        echo "<option value='{$matkul['mata_kuliah']}'>{$matkul['mata_kuliah']}</option>";
                    }
                    ?>
                </select>
            </div>
            <div class="col-md-3">
                <label>&nbsp;</label><br>
                <button type="button" class="btn btn-info text-white" onclick="filterAbsensi()">
                    <i class="fas fa-filter me-2"></i>Filter
                </button>
            </div>
            <div class="col-md-3 text-end">
                <label>&nbsp;</label><br>
                <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#tambahAbsensiModal">
                    <i class="fas fa-plus-circle me-2"></i>Tambah Absensi
                </button>
            </div>
        </div>

        <!-- MODAL TAMBAH ABSENSI -->
        <div class="modal fade" id="tambahAbsensiModal">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Tambah Absensi</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <form action="tambah_absensi.php" method="POST">
                            <div class="mb-3">
                                <label>NIM Mahasiswa</label>
                                <select name="nim" class="form-control" required>
                                    <option value="">-- Pilih Mahasiswa --</option>
                                    <?php
                                    $qMhs = mysqli_query($koneksi, "SELECT * FROM mahasiswa ORDER BY nama");
                                    while($mhs = mysqli_fetch_assoc($qMhs)) {
                                        echo "<option value='{$mhs['nim']}'>{$mhs['nim']} - {$mhs['nama']}</option>";
                                    }
                                    ?>
                                </select>
                            </div>

                            <div class="mb-3">
                                <label>Mata Kuliah</label>
                                <input type="text" name="mata_kuliah" class="form-control" required>
                            </div>

                            <div class="mb-3">
                                <label>Tanggal</label>
                                <input type="date" name="tanggal" class="form-control" value="<?= date('Y-m-d'); ?>" required>
                            </div>

                            <div class="mb-3">
                                <label>Status</label>
                                <select name="status" class="form-control" required>
                                    <option value="Hadir">Hadir</option>
                                    <option value="Izin">Izin</option>
                                    <option value="Sakit">Sakit</option>
                                    <option value="Alpha">Alpha</option>
                                </select>
                            </div>

                            <div class="mb-3">
                                <label>Keterangan (Opsional)</label>
                                <textarea name="keterangan" class="form-control" rows="3"></textarea>
                            </div>

                            <button type="submit" class="btn btn-primary">Simpan</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <!-- TABEL ABSENSI -->
        <div id="tabelAbsensi">
            <table class="table table-striped table-bordered">
                <thead>
                    <tr>
                        <th>NO</th>
                        <th>NIM</th>
                        <th>NAMA MAHASISWA</th>
                        <th>MATA KULIAH</th>
                        <th>TANGGAL</th>
                        <th>STATUS</th>
                        <th>KETERANGAN</th>
                        <th>AKSI</th>
                    </tr>
                </thead>

                <tbody>
                <?php
                $query = mysqli_query($koneksi, "SELECT a.*, m.nama 
                                                 FROM absensi a 
                                                 JOIN mahasiswa m ON a.nim = m.nim 
                                                 ORDER BY a.tanggal DESC, a.mata_kuliah");
                $no = 1;
                while ($data = mysqli_fetch_assoc($query)) {
                    $statusClass = '';
                    switch($data['status']) {
                        case 'Hadir': $statusClass = 'status-hadir'; break;
                        case 'Izin': $statusClass = 'status-izin'; break;
                        case 'Sakit': $statusClass = 'status-sakit'; break;
                        case 'Alpha': $statusClass = 'status-alpha'; break;
                    }
                ?>
                    <tr class="<?= $statusClass; ?>">
                        <td><?= $no++; ?></td>
                        <td><?= $data['nim']; ?></td>
                        <td><?= $data['nama']; ?></td>
                        <td><?= $data['mata_kuliah']; ?></td>
                        <td><?= date('d-m-Y', strtotime($data['tanggal'])); ?></td>
                        <td><strong><?= $data['status']; ?></strong></td>
                        <td><?= $data['keterangan'] ?? '-'; ?></td>
                        <td>
                            <button class="btn btn-success btn-sm me-1 edit-button"
                                    data-bs-toggle="modal"
                                    data-bs-target="#editAbsensiModal"
                                    data-id="<?= $data['id']; ?>"
                                    data-nim="<?= $data['nim']; ?>"
                                    data-matkul="<?= $data['mata_kuliah']; ?>"
                                    data-tanggal="<?= $data['tanggal']; ?>"
                                    data-status="<?= $data['status']; ?>"
                                    data-keterangan="<?= $data['keterangan']; ?>">
                                <i class="fas fa-edit"></i> Edit
                            </button>
                            <a href="hapus_absensi.php?id=<?= $data['id']; ?>" 
                               class="btn btn-danger btn-sm"
                               onclick="return confirm('Apakah Anda yakin ingin menghapus data absensi ini?');">
                                <i class="fas fa-trash-alt"></i> Delete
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
</div>

<!-- MODAL EDIT ABSENSI -->
<div class="modal fade" id="editAbsensiModal">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Edit Absensi</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form action="ubah_absensi.php" method="POST">
                    <input type="hidden" id="edit-id" name="id">
                    
                    <div class="mb-3">
                        <label>NIM</label>
                        <input type="text" id="edit-nim" class="form-control" readonly>
                    </div>

                    <div class="mb-3">
                        <label>Mata Kuliah</label>
                        <input type="text" id="edit-matkul" name="mata_kuliah" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label>Tanggal</label>
                        <input type="date" id="edit-tanggal" name="tanggal" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label>Status</label>
                        <select id="edit-status" name="status" class="form-control" required>
                            <option value="Hadir">Hadir</option>
                            <option value="Izin">Izin</option>
                            <option value="Sakit">Sakit</option>
                            <option value="Alpha">Alpha</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label>Keterangan</label>
                        <textarea id="edit-keterangan" name="keterangan" class="form-control" rows="3"></textarea>
                    </div>

                    <button type="submit" class="btn btn-primary">Update</button>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>

<script>
// Script untuk Modal Edit
document.addEventListener('DOMContentLoaded', function () {
    const editButtons = document.querySelectorAll('.edit-button');
    
    editButtons.forEach(button => {
        button.addEventListener('click', function () {
            document.getElementById('edit-id').value = this.getAttribute('data-id');
            document.getElementById('edit-nim').value = this.getAttribute('data-nim');
            document.getElementById('edit-matkul').value = this.getAttribute('data-matkul');
            document.getElementById('edit-tanggal').value = this.getAttribute('data-tanggal');
            document.getElementById('edit-status').value = this.getAttribute('data-status');
            document.getElementById('edit-keterangan').value = this.getAttribute('data-keterangan');
        });
    });
});

// Filter Absensi
function filterAbsensi() {
    const tanggal = document.getElementById('filterTanggal').value;
    const matkul = document.getElementById('filterMatkul').value;
    
    window.location.href = `absensi.php?tanggal=${tanggal}&matkul=${matkul}`;
}
</script>

</body>
</html>