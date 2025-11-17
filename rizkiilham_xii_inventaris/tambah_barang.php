<?php 
session_start();
include 'config.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

if (!isset($_SESSION['role']) || strtolower($_SESSION['role']) !== 'admin') {
    header("Location: access_denied.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nama = trim($_POST['nama']);
    $kategori = $_POST['kategori'];
    $stok = $_POST['stok'];
    $harga = $_POST['harga'];
    $tanggal = $_POST['tanggal'];

    // Validasi input
    if ($nama == "" || $stok == "" || $harga == "" || $stok < 0 || $harga < 0 || $stok < 5) {
        echo "<script>alert('Input tidak valid! Pastikan semua data diisi, tidak negatif, dan stok minimal 5.');</script>";
    } else {
        // Perbaikan query sesuai dengan struktur tabel items
        mysqli_query($conn, "INSERT INTO items (nama_barang, kategori_barang, jumlah_stok, harga_barang, tanggal_masuk)
                             VALUES ('$nama','$kategori','$stok','$harga','$tanggal')");
        
        echo "<div class='alert alert-success alert-dismissible fade show' role='alert'>
              <i class='fas fa-check-circle me-2'></i> Barang berhasil ditambahkan!
              <button type='button' class='btn-close' data-bs-dismiss='alert' aria-label='Close'></button>
            </div>";
        
        echo "<meta http-equiv='refresh' content='2;url=index.php'>";
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Tambah Barang - Inventaris</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <style>
    :root {
      --primary-color: #0d6efd;
      --secondary-color: #6c757d;
      --warning-color: #f39c12;
      --danger-color: #e74c3c;
      --success-color: #28a745;
      --light-bg: #f8f9fb;
      --light-text: #212529;
      --sidebar-width: 250px;
    }

    body {
      background-color: var(--light-bg);
      font-family: 'Poppins', sans-serif;
      color: var(--light-text);
    }

    .sidebar {
      position: fixed;
      top: 0;
      left: 0;
      height: 100vh;
      width: var(--sidebar-width);
      background: linear-gradient(135deg, var(--primary-color), #0056b3);
      box-shadow: 2px 0 10px rgba(0,0,0,0.1);
      z-index: 1000;
      transition: all 0.3s ease;
    }

    .sidebar-header {
      padding: 20px;
      text-align: center;
      border-bottom: 1px solid rgba(255,255,255,0.1);
    }

    .sidebar-header h3 {
      color: white;
      margin: 0;
      font-weight: 700;
    }

    .sidebar-header p {
      color: rgba(255,255,255,0.7);
      margin: 5px 0 0 0;
      font-size: 0.9rem;
    }

    .user-info {
      background: rgba(255, 255, 255, 0.2);
      backdrop-filter: blur(10px);
      border-radius: 10px;
      padding: 10px;
      margin-top: 15px;
      color: white;
      font-weight: 500;
      font-size: 0.9rem;
    }

    .user-info i {
      margin-right: 8px;
    }

    .sidebar-menu {
      padding: 20px 0;
    }

    .sidebar-menu .nav-link {
      color: rgba(255,255,255,0.8);
      padding: 15px 20px;
      display: flex;
      align-items: center;
      transition: all 0.3s ease;
      border-radius: 0;
      margin: 5px 15px;
    }

    .sidebar-menu .nav-link:hover {
      color: white;
      background-color: rgba(255,255,255,0.1);
    }

    .sidebar-menu .nav-link.active {
      color: white;
      background-color: rgba(255,255,255,0.2);
      border-left: 4px solid white;
    }

    .sidebar-menu .nav-link i {
      margin-right: 10px;
      width: 20px;
      text-align: center;
    }

    .sidebar-footer {
      position: absolute;
      bottom: 0;
      left: 0;
      width: 100%;
      padding: 20px;
      border-top: 1px solid rgba(255,255,255,0.1);
    }

    .main-content {
      margin-left: var(--sidebar-width);
      padding: 20px;
      transition: all 0.3s ease;
    }

    .header-section {
      background: linear-gradient(135deg, var(--primary-color), #0056b3);
      border-radius: 15px;
      padding: 25px 20px;
      margin-bottom: 30px;
      box-shadow: 0 8px 20px rgba(13, 110, 253, 0.2);
      position: relative;
      overflow: hidden;
    }

    .header-section::before {
      content: "";
      position: absolute;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" width="100" height="100" viewBox="0 0 100 100"><rect width="100" height="100" fill="none"/><path d="M0,0 L100,100 M0,100 L100,0" stroke="rgba(255,255,255,0.1)" stroke-width="2"/></svg>');
      opacity: 0.3;
    }

    .header-title {
      color: white;
      text-shadow: 0 2px 4px rgba(0,0,0,0.2);
      font-size: 2rem;
      font-weight: 700;
      position: relative;
      z-index: 2;
      display: flex;
      align-items: center;
      justify-content: center;
    }

    .header-title i {
      margin-right: 15px;
      font-size: 2.5rem;
    }

    .sidebar-toggle {
      position: fixed;
      top: 20px;
      left: 20px;
      z-index: 1001;
      background: var(--primary-color);
      color: white;
      border: none;
      border-radius: 5px;
      padding: 10px;
      display: none;
      cursor: pointer;
    }

    .btn-custom {
      border-radius: 10px;
      font-weight: 600;
      padding: 10px 20px;
      position: relative;
      overflow: hidden;
      border: none;
      box-shadow: 0 4px 6px rgba(0,0,0,0.1);
    }

    .btn-primary { 
      background: linear-gradient(45deg, var(--primary-color), #0056b3); 
      color: white;
    }
    
    .btn-secondary { 
      background: linear-gradient(45deg, var(--secondary-color), #5a6268); 
      color: white;
    }
    
    .btn-warning { 
      background: linear-gradient(45deg, var(--warning-color), #d68910); 
      color: white;
    }
    
    .btn-danger { 
      background: linear-gradient(45deg, var(--danger-color), #c0392b); 
      color: white;
    }
    
    .btn-success { 
      background: linear-gradient(45deg, var(--success-color), #218838); 
      color: white;
    }
    
    .btn-outline-primary { 
      border: 2px solid var(--primary-color);
      color: var(--primary-color);
      background: transparent;
    }

    .form-control, .form-select {
      border-radius: 10px;
      border: 1px solid #ced4da;
      padding: 12px 15px;
      box-shadow: 0 2px 5px rgba(0,0,0,0.05);
    }

    .form-control:focus, .form-select:focus {
      border-color: var(--primary-color);
      box-shadow: 0 0 0 0.25rem rgba(13, 110, 253, 0.25);
    }

    .form-control::placeholder {
      color: #6c757d;
      opacity: 1;
    }

    .form-label {
      font-weight: 600;
      color: var(--primary-color);
      margin-bottom: 8px;
    }

    .alert {
      border-radius: 15px;
      border: none;
      box-shadow: 0 5px 15px rgba(0,0,0,0.1);
      margin-bottom: 20px;
    }

    .alert-success {
      background: linear-gradient(45deg, var(--success-color), #218838);
      color: white;
    }

    @media (max-width: 768px) {
      .sidebar {
        transform: translateX(-100%);
      }
      
      .sidebar.active {
        transform: translateX(0);
      }
      
      .main-content {
        margin-left: 0;
      }
      
      .sidebar-toggle {
        display: block;
      }
      
      .header-title {
        font-size: 1.5rem;
      }
      
      .header-title i {
        font-size: 2rem;
      }
      
      .btn-sm {
        width: 100%;
        margin-bottom: 10px;
      }
    }
  </style>
</head>

<body>
  <?php include 'sidebar.php'; ?>

  <div class="main-content">
    <div class="header-section">
      <h1 class="header-title">
        <i class="fas fa-plus-circle"></i>
        Tambah Barang Baru
      </h1>
    </div>

    <div class="card">
      <div class="card-body p-4">
        <form method="post" class="needs-validation" novalidate>
          <div class="mb-3">
            <label class="form-label">Nama Barang</label>
            <input type="text" name="nama" class="form-control" placeholder="Masukkan nama barang..." required>
            <div class="invalid-feedback">Nama barang wajib diisi.</div>
          </div>

          <div class="mb-3">
            <label class="form-label">Kategori</label>
            <select name="kategori" class="form-select" required>
              <option value="">Pilih Kategori</option>
              <?php
              $kat = mysqli_query($conn, "SELECT * FROM categories ORDER BY nama_kategori ASC");
              while ($k = mysqli_fetch_assoc($kat)) {
                echo "<option value='{$k['id']}'>{$k['nama_kategori']}</option>";
              }
              ?>
            </select>
            <div class="invalid-feedback">Silakan pilih kategori.</div>
          </div>

          <div class="row g-3">
            <div class="col-md-6">
              <label class="form-label">Jumlah Stok</label>
              <input type="number" name="stok" min="5" class="form-control" placeholder="Masukkan jumlah stok (minimal 5)" required>
              <div class="invalid-feedback">Stok tidak boleh kosong, negatif, atau kurang dari 5.</div>
            </div>
            <div class="col-md-6">
              <label class="form-label">Harga Barang (Rp)</label>
              <input type="number" name="harga" min="0" step="0.01" class="form-control" placeholder="Masukkan harga barang" required>
              <div class="invalid-feedback">Harga tidak boleh kosong atau negatif.</div>
            </div>
          </div>

          <div class="mt-3 mb-4">
            <label class="form-label">Tanggal Masuk</label>
            <input type="date" name="tanggal" class="form-control" value="<?= date('Y-m-d') ?>" required>
            <div class="invalid-feedback">Tanggal masuk wajib diisi.</div>
          </div>

          <div class="d-flex flex-wrap justify-content-between gap-2">
            <a href="index.php" class="btn btn-secondary btn-custom">
              <i class="fas fa-arrow-left me-2"></i> Kembali
            </a>
            <button type="submit" class="btn btn-success btn-custom">
              <i class="fas fa-save me-2"></i> Simpan Data
            </button>
          </div>
        </form>
      </div>
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
  <script>
    document.getElementById('sidebarToggle').addEventListener('click', function() {
      document.getElementById('sidebar').classList.toggle('active');
    });

    document.addEventListener('click', function(event) {
      const sidebar = document.getElementById('sidebar');
      const sidebarToggle = document.getElementById('sidebarToggle');
      
      if (window.innerWidth <= 768 && 
          !sidebar.contains(event.target) && 
          !sidebarToggle.contains(event.target) && 
          sidebar.classList.contains('active')) {
        sidebar.classList.remove('active');
      }
    });

    (() => {
      'use strict'
      const forms = document.querySelectorAll('.needs-validation')
      Array.from(forms).forEach(form => {
        form.addEventListener('submit', event => {
          if (!form.checkValidity()) {
            event.preventDefault()
            event.stopPropagation()
          }
          form.classList.add('was-validated')
        }, false)
      })
    })()
  </script>
</body>
</html>