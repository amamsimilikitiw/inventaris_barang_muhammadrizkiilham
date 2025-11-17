<?php 
session_start();

include 'config.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

if ($_SESSION['role'] !== 'Admin') {
    header("Location: access_denied.php");
    exit();
}

 $edit_data = null;
if (isset($_GET['edit_id'])) {
    $edit_id = $_GET['edit_id'];
    $edit_query = "SELECT * FROM items WHERE id = $edit_id";
    $edit_result = mysqli_query($conn, $edit_query);
    $edit_data = mysqli_fetch_assoc($edit_result);
}

 $kategori_query = "SELECT * FROM categories ORDER BY nama_kategori ASC";
 $kategori_result = mysqli_query($conn, $kategori_query);
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Inventaris Barang</title>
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

    .table {
      border-radius: 15px;
      overflow: hidden;
      box-shadow: 0 5px 15px rgba(0,0,0,0.08);
    }

    .table thead {
      background: linear-gradient(45deg, var(--primary-color), #0056b3);
      color: white;
    }

    .pagination .page-link {
      border: none;
      border-radius: 10px;
      color: var(--primary-color);
      font-weight: 600;
      margin: 0 3px;
      box-shadow: 0 2px 5px rgba(0,0,0,0.1);
    }

    .pagination .active .page-link {
      background: linear-gradient(45deg, var(--primary-color), #0056b3);
      border-color: var(--primary-color);
      color: white;
      font-weight: 700;
      box-shadow: 0 4px 8px rgba(13, 110, 253, 0.3);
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

    .input-group-text {
      background-color: transparent;
      border-right: none;
      color: #6c757d;
    }

    .badge {
      font-weight: 600;
      padding: 6px 10px;
    }

    .modal-content {
      border-radius: 15px;
      border: none;
      box-shadow: 0 10px 30px rgba(0,0,0,0.2);
    }

    .modal-header {
      background: linear-gradient(45deg, var(--primary-color), #0056b3);
      color: white;
      border-radius: 15px 15px 0 0;
      border: none;
    }

    .modal-footer {
      border: none;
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
        <i class="fas fa-warehouse"></i>
        Sistem Manajemen Inventaris Barang
      </h1>
    </div>

    <?php
    if (isset($_SESSION['success'])) {
        echo "<div class='alert alert-success alert-dismissible fade show' role='alert'>
              <i class='fas fa-check-circle me-2'></i> " . $_SESSION['success'] . "
              <button type='button' class='btn-close' data-bs-dismiss='alert' aria-label='Close'></button>
            </div>";
        unset($_SESSION['success']);
    }

    if (isset($_SESSION['error'])) {
        echo "<div class='alert alert-danger alert-dismissible fade show' role='alert'>
              <i class='fas fa-exclamation-circle me-2'></i> " . $_SESSION['error'] . "
              <button type='button' class='btn-close' data-bs-dismiss='alert' aria-label='Close'></button>
            </div>";
        unset($_SESSION['error']);
    }
    ?>

    <form class="row gy-3 gx-3 align-items-center mb-4" method="GET">
      <div class="col-12 col-md-5">
        <div class="input-group">
          <span class="input-group-text bg-transparent border-end-0">
            <i class="fas fa-search"></i>
          </span>
          <input type="text" name="search" class="form-control border-start-0" placeholder="Cari nama barang..." 
                 value="<?= htmlspecialchars($_GET['search'] ?? '') ?>">
        </div>
      </div>
      <div class="col-8 col-md-4">
        <select name="kategori" class="form-select" onchange="this.form.submit()">
          <option value="">Semua Kategori</option>
          <?php
          mysqli_data_seek($kategori_result, 0); 
          while ($k = mysqli_fetch_assoc($kategori_result)) {
            $sel = ($_GET['kategori'] ?? '') == $k['id'] ? 'selected' : '';
            echo "<option value='{$k['id']}' $sel>{$k['nama_kategori']}</option>";
          }
          ?>
        </select>
      </div>
      <div class="col-4 col-md-3 text-end">
        <button class="btn btn-outline-primary w-100 btn-custom">
          <i class="fas fa-filter me-2"></i> Cari
        </button>
      </div>
    </form>

    <?php
    $limit = 10;
    $page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
    $start = ($page - 1) * $limit;

    $where = "WHERE 1";
    if (!empty($_GET['search'])) {
      $s = mysqli_real_escape_string($conn, $_GET['search']);
      $where .= " AND items.nama_barang LIKE '%$s%'";
    }

    if (!empty($_GET['kategori'])) {
      $k = mysqli_real_escape_string($conn, $_GET['kategori']);
      // Perbaikan: menyesuaikan nama kolom kategori_barang
      $where .= " AND items.kategori_barang='$k'";
    }

    $totalQuery = "SELECT COUNT(*) as total FROM items $where";
    $totalData = mysqli_fetch_assoc(mysqli_query($conn, $totalQuery))['total'];
    $totalPages = ceil($totalData / $limit);

    // Perbaikan: menyesuaikan nama kolom dan join dengan tabel categories
    $query = "SELECT items.*, categories.nama_kategori 
              FROM items 
              JOIN categories ON items.kategori_barang = categories.id 
              $where 
              ORDER BY items.id ASC 
              LIMIT $start, $limit";
    $data = mysqli_query($conn, $query);
    ?>

    <div class="d-flex flex-wrap justify-content-end gap-2 mb-4">
      <a href="export_pdf.php?search=<?= $_GET['search'] ?? '' ?>&kategori=<?= $_GET['kategori'] ?? '' ?>" 
         class="btn btn-danger btn-custom">
         <i class="fas fa-file-pdf me-2"></i> Export PDF
      </a>
      <a href="export_excel.php?search=<?= $_GET['search'] ?? '' ?>&kategori=<?= $_GET['kategori'] ?? '' ?>" 
         class="btn btn-success btn-custom">
         <i class="fas fa-file-excel me-2"></i> Export Excel
      </a>
    </div>

    <div class="table-responsive shadow-sm rounded-4">
      <table class="table table-striped align-middle mb-0">
        <thead>
          <tr>
            <th class="text-center">No</th>
            <th>Nama Barang</th>
            <th>Kategori</th>
            <th class="text-center">Stok</th>
            <th>Harga</th>
            <th>Tanggal Masuk</th>
            <th class="text-center">Aksi</th>
          </tr>
        </thead>
        <tbody>
          <?php
          if (mysqli_num_rows($data) > 0):
            $no = $start + 1;
            while ($d = mysqli_fetch_assoc($data)):
          ?>
          <tr>
            <td class="text-center"><?= $no++; ?></td>
            <td><?= htmlspecialchars($d['nama_barang']); ?></td>
            <td><?= htmlspecialchars($d['nama_kategori']); ?></td>
            <td class="text-center">
              <!-- Perbaikan: menyesuaikan nama kolom jumlah_stok -->
              <span class="badge bg-primary rounded-pill px-3 py-1"><?= $d['jumlah_stok']; ?></span>
            </td>
            <!-- Perbaikan: menyesuaikan nama kolom harga_barang -->
            <td>Rp <?= number_format($d['harga_barang'], 0, ',', '.'); ?></td>
            <td><?= date('d-m-Y', strtotime($d['tanggal_masuk'])); ?></td>
            <td class="text-center">
              <button class="btn btn-warning btn-sm btn-custom me-1" data-bs-toggle="modal" data-bs-target="#editModal<?= $d['id']; ?>">
                <i class="fas fa-edit"></i>
              </button>
              <a href="hapus_barang.php?id=<?= $d['id']; ?>" 
                 onclick="return confirm('Yakin ingin menghapus data ini?')" 
                 class="btn btn-danger btn-sm btn-custom">
                <i class="fas fa-trash-alt"></i>
              </a>
            </td>
          </tr>
          
          <div class="modal fade" id="editModal<?= $d['id']; ?>" tabindex="-1" aria-labelledby="editModalLabel<?= $d['id']; ?>" aria-hidden="true">
            <div class="modal-dialog modal-lg">
              <div class="modal-content">
                <div class="modal-header">
                  <h5 class="modal-title" id="editModalLabel<?= $d['id']; ?>">
                    <i class="fas fa-edit me-2"></i> Edit Barang
                  </h5>
                  <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                  <form method="post" action="edit_barang.php" enctype="multipart/form-data">
                    <input type="hidden" name="id" value="<?= $d['id']; ?>">
                    
                    <div class="row">
                      <div class="col-md-6">
                        <div class="mb-3">
                          <label for="nama_barang<?= $d['id']; ?>" class="form-label">Nama Barang</label>
                          <input type="text" class="form-control" id="nama_barang<?= $d['id']; ?>" name="nama_barang" 
                                 value="<?= htmlspecialchars($d['nama_barang']); ?>" required>
                        </div>
                      </div>
                      <div class="col-md-6">
                        <div class="mb-3">
                          <!-- Perbaikan: menyesuaikan nama field kategori_barang -->
                          <label for="kategori_barang<?= $d['id']; ?>" class="form-label">Kategori</label>
                          <select class="form-select" id="kategori_barang<?= $d['id']; ?>" name="kategori_barang" required>
                            <?php
                            mysqli_data_seek($kategori_result, 0); // Reset pointer
                            while ($kat = mysqli_fetch_assoc($kategori_result)) {
                              // Perbaikan: menyesuaikan nama field kategori_barang
                              $selected = ($d['kategori_barang'] == $kat['id']) ? 'selected' : '';
                              echo "<option value='{$kat['id']}' $selected>{$kat['nama_kategori']}</option>";
                            }
                            ?>
                          </select>
                        </div>
                      </div>
                    </div>
                    
                    <div class="row">
                      <div class="col-md-4">
                        <div class="mb-3">
                          <!-- Perbaikan: menyesuaikan nama field jumlah_stok -->
                          <label for="jumlah_stok<?= $d['id']; ?>" class="form-label">Stok</label>
                          <input type="number" class="form-control" id="jumlah_stok<?= $d['id']; ?>" name="jumlah_stok" min="0"
                                 value="<?= $d['jumlah_stok']; ?>" required>
                        </div>
                      </div>
                      <div class="col-md-4">
                        <div class="mb-3">
                          <!-- Perbaikan: menyesuaikan nama field harga_barang -->
                          <label for="harga_barang<?= $d['id']; ?>" class="form-label">Harga (Rp)</label>
                          <input type="number" class="form-control" id="harga_barang<?= $d['id']; ?>" name="harga_barang" min="0" step="0.01"
                                 value="<?= $d['harga_barang']; ?>" required>
                        </div>
                      </div>
                      <div class="col-md-4">
                        <div class="mb-3">
                          <label for="tanggal_masuk<?= $d['id']; ?>" class="form-label">Tanggal Masuk</label>
                          <input type="date" class="form-control" id="tanggal_masuk<?= $d['id']; ?>" name="tanggal_masuk"
                                 value="<?= $d['tanggal_masuk']; ?>" required>
                        </div>
                      </div>
                    </div>
                    
                    <div class="mb-3">
                      <label for="foto<?= $d['id']; ?>" class="form-label">Foto Barang</label>
                      <input type="file" class="form-control" id="foto<?= $d['id']; ?>" name="foto" accept="image/*">
                      <small class="text-muted">Kosongkan jika tidak ingin mengubah foto</small>
                      <?php if (!empty($d['foto'])): ?>
                        <div class="mt-2">
                          <img src="uploads/<?= htmlspecialchars($d['foto']); ?>" alt="Foto Barang" class="img-thumbnail" style="max-height: 100px;">
                        </div>
                      <?php endif; ?>
                    </div>
                </div>
                <div class="modal-footer">
                  <button type="button" class="btn btn-secondary btn-custom" data-bs-dismiss="modal">
                    <i class="fas fa-times me-2"></i> Batal
                  </button>
                  <button type="submit" name="update" class="btn btn-primary btn-custom">
                    <i class="fas fa-save me-2"></i> Simpan Perubahan
                  </button>
                  </form>
                </div>
              </div>
            </div>
          </div>
          <?php endwhile; else: ?>
          <tr>
            <td colspan="7" class="text-center py-4 text-muted">
              <i class="fas fa-inbox fa-2x mb-2 d-block"></i>
              Tidak ada data ditemukan
            </td>
          </tr>
          <?php endif; ?>
        </tbody>
      </table>
    </div>

    <nav class="mt-4">
      <ul class="pagination justify-content-center flex-wrap">
        <?php if ($page > 1): ?>
          <li class="page-item">
            <a class="page-link" href="?page=<?= $page - 1; ?>&search=<?= $_GET['search'] ?? ''; ?>&kategori=<?= $_GET['kategori'] ?? ''; ?>">
              <i class="fas fa-chevron-left me-1"></i> Prev
            </a>
          </li>
        <?php endif; ?>

        <?php for ($i = 1; $i <= $totalPages; $i++): ?>
          <li class="page-item <?= ($page == $i) ? 'active' : ''; ?>">
            <a class="page-link" href="?page=<?= $i; ?>&search=<?= $_GET['search'] ?? ''; ?>&kategori=<?= $_GET['kategori'] ?? ''; ?>">
              <?= $i; ?>
            </a>
          </li>
        <?php endfor; ?>

        <?php if ($page < $totalPages): ?>
          <li class="page-item">
            <a class="page-link" href="?page=<?= $page + 1; ?>&search=<?= $_GET['search'] ?? ''; ?>&kategori=<?= $_GET['kategori'] ?? ''; ?>">
              Next <i class="fas fa-chevron-right ms-1"></i>
            </a>
          </li>
        <?php endif; ?>
      </ul>
    </nav>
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
  </script>
</body>
</html>