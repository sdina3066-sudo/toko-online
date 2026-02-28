<?php
session_start();
if (!isset($_SESSION['username'])) {
  header("Location: login.php");
  exit();
}
$role = $_SESSION['role'];
?>
<!doctype html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
  <title>Dashboard</title>
  <style>
    .sidebar {
      position: fixed;
      top: 0;
      left: 0;
      width: 230px;
      height: 100vh;
      background-color: #181717ff;
      padding-top: 70px;
      overflow-y: auto;
    }

    .content {
      margin-left: 240px;
      padding: 25px;
      margin-top: 56px;
    }

    .nav-link:hover {
      background-color: black;
      color: white !important;
    }

    body {
      background: #fff7f7ff;
      background-attachment: fixed;
    }

    #video {
      width: 100%;
      max-width: 500px;
      border: 2px solid #ddd;
      border-radius: 10px;
    }

    #canvas {
      display: none;
    }

    .camera-container {
      text-align: center;
      margin-top: 20px;
    }

    .btn-capture {
      margin-top: 15px;
      padding: 10px 30px;
      font-size: 16px;
    }

    .preview-image {
      max-width: 500px;
      width: 100%;
      border: 2px solid #28a745;
      border-radius: 10px;
      margin-top: 15px;
    }
  </style>
</head>

<body>
  <!-- Navbar -->
  <nav class="navbar navbar-expand-lg fixed-top" style="background-color: #000000ff;">
    <div class="container-fluid">
      <a class="navbar-brand text-white" href="#">Selamat datang, <?php echo $_SESSION['username']; ?>!</a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse" id="navbarSupportedContent">
        <div class="ms-auto d-flex align-items-center">
          <div class="icon text-white">
            <i class="fas fa-envelope-square me-3"></i>
            <i class="fas fa-bell-slash me-3"></i>
            <i class="fas fa-user-circle me-3"></i>
            <a href="logout.php" class="text-white ms-3" title="Logout">
              <i class="fas fa-sign-out-alt me-3"></i>
            </a>
          </div>
        </div>
      </div>
    </div>
  </nav>

  <!-- Sidebar -->
  <div class="sidebar">
    <ul class="nav flex-column ms-3 mb-5">
      <li class="nav-item">
        <a class="nav-link active text-white" href="dashboard.php">
          <i class="fas fa-tachometer-alt me-2"></i>Dashboard
        </a>
        <hr class="bg-secondary">
      </li>
      <?php if ($role === 'mahasiswa' || $role === 'admin'): ?>
        <li class="nav-item">
          <a class="nav-link text-white" href="mahasiswa.php">
            <i class="fas fa-user-graduate me-2"></i>Daftar Mahasiswa
          </a>
          <hr class="bg-secondary">
        </li>
      <?php endif; ?>

      <?php if ($role === 'dosen' || $role === 'admin'): ?>
        <li class="nav-item">
          <a class="nav-link text-white" href="dosen.php">
            <i class="fas fa-chalkboard-teacher me-2"></i>Daftar Dosen
          </a>
          <hr class="bg-secondary">
        </li>
      <?php endif; ?>

      <?php if ($role === 'pegawai' || $role === 'admin'): ?>
        <li class="nav-item">
          <a class="nav-link text-white" href="pegawai.php">
            <i class="fas fa-users me-2"></i>Daftar Pegawai
          </a>
          <hr class="bg-secondary">
        </li>
      <?php endif; ?>

      <?php if ($role === 'mahasiswa' || $role === 'admin'): ?>
        <li class="nav-item">
          <a class="nav-link text-white" href="calon_mahasiswa.php">
            <i class="fas fa-users me-2"></i>Calon Mahasiswa
          </a>
          <hr class="bg-secondary">
        </li>
      <?php endif; ?>
    </ul>
  </div>

  <!-- Content -->
  <div class="content">
    <div class="card p-4 shadow-sm" style="border-radius: 15px;">
      <h3><i class="fas fa-tachometer-alt me-2"></i> Dashboard</h3>
      <hr>

      <!-- Dashboard Cards -->
      <div class="row text-white">
        <div class="col-md-4">
          <div class="card bg-primary mb-3">
            <div class="card-body">
              <h5 class="card-title"><i class="fas fa-user-graduate me-2"></i>Mahasiswa</h5>
              <p class="card-text">Total: 100</p>
            </div>
          </div>
        </div>

        <div class="col-md-4">
          <div class="card bg-success mb-3">
            <div class="card-body">
              <h5 class="card-title"><i class="fas fa-chalkboard-teacher me-2"></i>Dosen</h5>
              <p class="card-text">Total: 50</p>
            </div>
          </div>
        </div>

        <div class="col-md-4">
          <div class="card bg-warning mb-3">
            <div class="card-body">
              <h5 class="card-title"><i class="fas fa-users me-2"></i>Pegawai</h5>
              <p class="card-text">Total: 30</p>
            </div>
          </div>
        </div>
      </div>

      <!-- Fitur Absensi untuk Mahasiswa -->
      <?php if ($role === 'mahasiswa'): ?>
      <div class="card p-4 shadow-sm mt-4" style="border-radius: 15px;">
        <h4><i class="fas fa-camera me-2"></i> Absensi Mahasiswa</h4>
        <hr>
        
        <div class="camera-container">
          <video id="video" autoplay></video>
          <canvas id="canvas"></canvas>
          
          <div id="preview-container"></div>
          
          <div class="mt-3">
            <button id="start-camera" class="btn btn-primary btn-capture">
              <i class="fas fa-video me-2"></i>Buka Kamera
            </button>
            <button id="capture" class="btn btn-success btn-capture" style="display:none;">
              <i class="fas fa-camera me-2"></i>Ambil Foto
            </button>
            <button id="submit-absen" class="btn btn-info btn-capture" style="display:none;">
              <i class="fas fa-check me-2"></i>Kirim Absensi
            </button>
            <button id="retake" class="btn btn-warning btn-capture" style="display:none;">
              <i class="fas fa-redo me-2"></i>Ulangi
            </button>
          </div>

          <div id="status-message" class="alert mt-3" style="display:none;"></div>
        </div>
      </div>
      <?php endif; ?>
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
  
  <?php if ($role === 'mahasiswa'): ?>
  <script>
    const video = document.getElementById('video');
    const canvas = document.getElementById('canvas');
    const captureBtn = document.getElementById('capture');
    const startCameraBtn = document.getElementById('start-camera');
    const submitBtn = document.getElementById('submit-absen');
    const retakeBtn = document.getElementById('retake');
    const previewContainer = document.getElementById('preview-container');
    const statusMessage = document.getElementById('status-message');
    
    let stream = null;
    let capturedImage = null;

    // Buka kamera
    startCameraBtn.addEventListener('click', async () => {
      try {
        stream = await navigator.mediaDevices.getUserMedia({ 
          video: { 
            width: { ideal: 640 },
            height: { ideal: 480 }
          } 
        });
        video.srcObject = stream;
        video.style.display = 'block';
        startCameraBtn.style.display = 'none';
        captureBtn.style.display = 'inline-block';
        previewContainer.innerHTML = '';
        statusMessage.style.display = 'none';
      } catch (err) {
        showMessage('Error: Tidak dapat mengakses kamera. ' + err.message, 'danger');
      }
    });

    // Ambil foto
    captureBtn.addEventListener('click', () => {
      canvas.width = video.videoWidth;
      canvas.height = video.videoHeight;
      const context = canvas.getContext('2d');
      context.drawImage(video, 0, 0);
      
      capturedImage = canvas.toDataURL('image/jpeg');
      
      // Tampilkan preview
      previewContainer.innerHTML = `<img src="${capturedImage}" class="preview-image" alt="Preview">`;
      
      // Hentikan kamera
      if (stream) {
        stream.getTracks().forEach(track => track.stop());
      }
      video.style.display = 'none';
      captureBtn.style.display = 'none';
      submitBtn.style.display = 'inline-block';
      retakeBtn.style.display = 'inline-block';
    });

    // Ulangi foto
    retakeBtn.addEventListener('click', () => {
      previewContainer.innerHTML = '';
      capturedImage = null;
      submitBtn.style.display = 'none';
      retakeBtn.style.display = 'none';
      startCameraBtn.style.display = 'inline-block';
    });

    // Kirim absensi
    submitBtn.addEventListener('click', async () => {
      if (!capturedImage) {
        showMessage('Silakan ambil foto terlebih dahulu!', 'warning');
        return;
      }

      const formData = new FormData();
      formData.append('image', capturedImage);
      formData.append('username', '<?php echo $_SESSION['username']; ?>');

      try {
        const response = await fetch('simpan_absensi.php', {
          method: 'POST',
          body: formData
        });

        const result = await response.json();
        
        if (result.success) {
          showMessage('Absensi berhasil disimpan!', 'success');
          submitBtn.style.display = 'none';
          retakeBtn.style.display = 'none';
          setTimeout(() => {
            previewContainer.innerHTML = '';
            startCameraBtn.style.display = 'inline-block';
            statusMessage.style.display = 'none';
          }, 2000);
        } else {
          showMessage('Gagal menyimpan absensi: ' + result.message, 'danger');
        }
      } catch (err) {
        showMessage('Error: ' + err.message, 'danger');
      }
    });

    function showMessage(message, type) {
      statusMessage.className = `alert alert-${type} mt-3`;
      statusMessage.textContent = message;
      statusMessage.style.display = 'block';
    }
  </script>
  <?php endif; ?>
</body>

</html>