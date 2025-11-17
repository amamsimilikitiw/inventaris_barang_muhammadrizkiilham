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
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Manajemen Kategori Barang</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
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

    .card {
      border: none;
      border-radius: 15px;
      box-shadow: 0 8px 20px rgba(0,0,0,0.08);
      transition: none;
      overflow: hidden;
      margin-bottom: 25px;
    }

    .card-header {
      background: linear-gradient(45deg, var(--primary-color), #0056b3);
      color: white;
      border: none;
      padding: 15px 20px;
    }

    .btn-custom {
      border-radius: 10px;
      font-weight: 600;
      padding: 10px 20px;
      transition: none;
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
    
    .btn-danger { 
      background: linear-gradient(45deg, var(--danger-color), #c0392b); 
      color: white;
    }
    
    .btn-warning { 
      background: linear-gradient(45deg, var(--warning-color), #d68910); 
      color: white;
    }

    .form-control {
      border-radius: 10px;
      border: 1px solid #ced4da;
      padding: 12px 15px;
      transition: none;
      box-shadow: 0 2px 5px rgba(0,0,0,0.05);
    }

    .form-control:focus {
      border-color: var(--primary-color);
      box-shadow: 0 0 0 0.25rem rgba(13, 110, 253, 0.25);
    }

    .form-control::placeholder {
      color: #6c757d;
      opacity: 1;
    }

    .table {
      border-radius: 15px;
      overflow: hidden;
      transition: none;
      box-shadow: 0 5px 15px rgba(0,0,0,0.08);
    }

    .table thead {
      background: linear-gradient(45deg, var(--primary-color), #0056b3);
      color: white;
    }

    .table tbody tr {
      transition: none;
    }

    .pagination .page-link {
      border: none;
      border-radius: 10px;
      color: var(--primary-color);
      font-weight: 600;
      transition: none;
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

    .chart-container {
      position: relative;
      height: 300px;
      width: 100%;
      padding: 15px;
    }

    .stats-card {
      border-radius: 15px;
      padding: 20px;
      margin-bottom: 20px;
      transition: none;
      box-shadow: 0 5px 15px rgba(0,0,0,0.08);
    }

    .stats-card .stats-icon {
      font-size: 2.5rem;
      margin-bottom: 15px;
      opacity: 0.8;
    }

    .stats-card h3 {
      font-size: 1.8rem;
      font-weight: 700;
      margin-bottom: 5px;
    }

    .stats-card p {
      margin: 0;
      opacity: 0.8;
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
      
      .stats-card {
        margin-bottom: 15px;
      }
    }
  </style>
</head>

<body>
  <?php include 'sidebar.php'; ?>

  <div class="main-content">
    <div class="header-section">
      <h1 class="header-title">
        <i class="fas fa-tags"></i>
        Manajemen Kategori Barang
      </h1>
    </div>

    <div class="row mb-4">
      <div class="col-md-4">
        <div class="stats-card text-center" style="background: linear-gradient(45deg, #4e73df, #224abe); color: white;">
          <div class="stats-icon">
            <i class="fas fa-tags"></i>
          </div>
          <h3 id="totalCategories">0</h3>
          <p>Total Kategori</p>
        </div>
      </div>
      <div class="col-md-4">
        <div class="stats-card text-center" style="background: linear-gradient(45deg, #1cc88a, #13875c); color: white;">
          <div class="stats-icon">
            <i class="fas fa-boxes"></i>
          </div>
          <h3 id="totalItems">0</h3>
          <p>Total Items</p>
        </div>
      </div>
      <div class="col-md-4">
        <div class="stats-card text-center" style="background: linear-gradient(45deg, #36b9cc, #258391); color: white;">
          <div class="stats-icon">
            <i class="fas fa-warehouse"></i>
          </div>
          <h3 id="totalStock">0</h3>
          <p>Total Stok</p>
        </div>
      </div>
    </div>

    <div class="card">
      <div class="card-header">
        <h5 class="mb-0"><i class="fas fa-chart-bar me-2"></i> Grafik Stok Berdasarkan Kategori</h5>
      </div>
      <div class="card-body">
        <div class="chart-container">
          <canvas id="stockChart"></canvas>
        </div>
      </div>
    </div>

    <div class="card">
      <div class="card-body p-4">
        <form method="post" class="mb-4">
          <div class="input-group">
            <input type="text" name="nama" class="form-control" placeholder="Nama kategori baru" required>
            <button name="tambah" class="btn btn-primary btn-custom">
              <i class="fas fa-plus-circle me-2"></i> Tambah
            </button>
          </div>
        </form>

        <?php
        if (isset($_POST['tambah'])) {
          $nama = trim($_POST['nama']);
          if ($nama != "") {
            mysqli_query($conn, "INSERT INTO categories (nama_kategori) VALUES ('$nama')");
            echo "<div class='alert alert-success alert-dismissible fade show' role='alert'>
                  <i class='fas fa-check-circle me-2'></i> Kategori berhasil ditambahkan!
                  <button type='button' class='btn-close' data-bs-dismiss='alert' aria-label='Close'></button>
                </div>";
            echo "<meta http-equiv='refresh' content='2;url=kategori.php'>";
          } else {
            echo "<div class='alert alert-danger alert-dismissible fade show' role='alert'>
                  <i class='fas fa-exclamation-circle me-2'></i> Nama kategori tidak boleh kosong!
                  <button type='button' class='btn-close' data-bs-dismiss='alert' aria-label='Close'></button>
                </div>";
          }
        }

        if (isset($_POST['edit'])) {
          $id = $_POST['id'];
          $nama = trim($_POST['nama_kategori']);
          if ($nama != "") {
            mysqli_query($conn, "UPDATE categories SET nama_kategori = '$nama' WHERE id = $id");
            echo "<div class='alert alert-info alert-dismissible fade show' role='alert'>
                  <i class='fas fa-edit me-2'></i> Kategori berhasil diperbarui!
                  <button type='button' class='btn-close' data-bs-dismiss='alert' aria-label='Close'></button>
                </div>";
            echo "<meta http-equiv='refresh' content='2;url=kategori.php'>";
          } else {
            echo "<div class='alert alert-danger alert-dismissible fade show' role='alert'>
                  <i class='fas fa-exclamation-circle me-2'></i> Nama kategori tidak boleh kosong!
                  <button type='button' class='btn-close' data-bs-dismiss='alert' aria-label='Close'></button>
                </div>";
          }
        }

        if (isset($_GET['hapus'])) {
          $id = $_GET['hapus'];
          mysqli_query($conn, "DELETE FROM categories WHERE id=$id");
          echo "<div class='alert alert-warning alert-dismissible fade show' role='alert'>
                <i class='fas fa-trash-alt me-2'></i> Kategori berhasil dihapus!
                <button type='button' class='btn-close' data-bs-dismiss='alert' aria-label='Close'></button>
              </div>";
          echo "<meta http-equiv='refresh' content='2;url=kategori.php'>";
        }

        $limit = 10;
        $page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
        $start = ($page - 1) * $limit;

        $result = mysqli_query($conn, "SELECT COUNT(*) AS total FROM categories");
        $row = mysqli_fetch_assoc($result);
        $total = $row['total'];
        $pages = ceil($total / $limit);

        $data = mysqli_query($conn, "SELECT * FROM categories ORDER BY id ASC LIMIT $start, $limit");
        ?>

        <div class="table-responsive">
          <table class="table table-striped align-middle mb-0">
            <thead>
              <tr>
                <th class="text-center">No</th>
                <th>Nama Kategori</th>
                <th class="text-center">Aksi</th>
              </tr>
            </thead>
            <tbody>
              <?php
              if (mysqli_num_rows($data) == 0) {
                echo "<tr>
                      <td colspan='3' class='text-center py-4'>
                        <i class='fas fa-inbox fa-2x mb-2 d-block text-muted'></i>
                        <span class='text-muted'>Belum ada kategori.</span>
                      </td>
                    </tr>";
              } else {
                $no = $start + 1;
                while ($d = mysqli_fetch_assoc($data)) {
                  echo "
                    <tr>
                      <td class='text-center'>{$no}</td>
                      <td>{$d['nama_kategori']}</td>
                      <td class='text-center'>
                        <button class='btn btn-warning btn-sm btn-custom me-1' data-bs-toggle='modal' data-bs-target='#editModal{$d['id']}'>
                          <i class='fas fa-edit'></i>
                        </button>
                        <a href='?hapus={$d['id']}' onclick='return confirm(\"Hapus kategori ini?\")' class='btn btn-danger btn-sm btn-custom'>
                          <i class='fas fa-trash-alt'></i>
                        </a>
                      </td>
                    </tr>
                  ";
                  
                  echo "
                    <div class='modal fade' id='editModal{$d['id']}' tabindex='-1' aria-labelledby='editModalLabel{$d['id']}' aria-hidden='true'>
                      <div class='modal-dialog'>
                        <div class='modal-content'>
                          <div class='modal-header'>
                            <h5 class='modal-title' id='editModalLabel{$d['id']}'>
                              <i class='fas fa-edit me-2'></i> Edit Kategori
                            </h5>
                            <button type='button' class='btn-close' data-bs-dismiss='modal' aria-label='Close'></button>
                          </div>
                          <div class='modal-body'>
                            <form method='post'>
                              <input type='hidden' name='id' value='{$d['id']}'>
                              <div class='mb-3'>
                                <label for='nama_kategori{$d['id']}' class='form-label'>Nama Kategori</label>
                                <input type='text' class='form-control' id='nama_kategori{$d['id']}' name='nama_kategori' value='{$d['nama_kategori']}' required>
                              </div>
                          </div>
                          <div class='modal-footer'>
                            <button type='button' class='btn btn-secondary btn-custom' data-bs-dismiss='modal'>
                              <i class='fas fa-times me-2'></i> Batal
                            </button>
                            <button type='submit' name='edit' class='btn btn-primary btn-custom'>
                              <i class='fas fa-save me-2'></i> Simpan
                            </button>
                          </div>
                            </form>
                        </div>
                      </div>
                    </div>
                  ";
                  
                  $no++;
                }
              }
              ?>
            </tbody>
          </table>
        </div>

        <?php if ($pages > 1) { ?>
        <nav class="mt-4">
          <ul class="pagination justify-content-center flex-wrap">
            <?php
            if ($page > 1) {
              echo "<li class='page-item'>
                    <a class='page-link' href='?page=".($page - 1)."'>
                      <i class='fas fa-chevron-left me-1'></i> Prev
                    </a>
                  </li>";
            }

            for ($i = 1; $i <= $pages; $i++) {
              $active = ($i == $page) ? 'active' : '';
              echo "<li class='page-item {$active}'>
                    <a class='page-link' href='?page=$i'>$i</a>
                  </li>";
            }

            if ($page < $pages) {
              echo "<li class='page-item'>
                    <a class='page-link' href='?page=".($page + 1)."'>
                      Next <i class='fas fa-chevron-right ms-1'></i>
                    </a>
                  </li>";
            }
            ?>
          </ul>
        </nav>
        <?php } ?>

        <div class="text-center mt-4">
          <a href="index.php" class="btn btn-secondary btn-custom">
            <i class="fas fa-arrow-left me-2"></i> Kembali
          </a>
        </div>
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

    <?php
    // Perbaikan: menyesuaikan nama kolom kategori_barang dan jumlah_stok
    $stockData = mysqli_query($conn, "SELECT c.nama_kategori, SUM(i.jumlah_stok) as total_stok 
                                      FROM categories c 
                                      LEFT JOIN items i ON c.id = i.kategori_barang 
                                      GROUP BY c.id, c.nama_kategori 
                                      ORDER BY total_stok DESC");

    $categories = [];
    $stocks = [];

    while ($row = mysqli_fetch_assoc($stockData)) {
        $categories[] = $row['nama_kategori'];
        $stocks[] = (int)$row['total_stok'];
    }

    $totalCategories = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM categories"))['total'];
    $totalItems = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM items"))['total'];
    // Perbaikan: menyesuaikan nama kolom jumlah_stok
    $totalStock = mysqli_fetch_assoc(mysqli_query($conn, "SELECT SUM(jumlah_stok) as total FROM items"))['total'];
    ?>

    document.getElementById('totalCategories').textContent = <?= $totalCategories ?>;
    document.getElementById('totalItems').textContent = <?= $totalItems ?>;
    document.getElementById('totalStock').textContent = <?= $totalStock ?>;

    const ctx = document.getElementById('stockChart').getContext('2d');
    const stockChart = new Chart(ctx, {
        type: 'bar',
        data: {
            labels: <?= json_encode($categories) ?>,
            datasets: [{
                label: 'Stok Barang',
                data: <?= json_encode($stocks) ?>,
                backgroundColor: [
                    'rgba(54, 162, 235, 0.7)',
                    'rgba(255, 99, 132, 0.7)',
                    'rgba(255, 206, 86, 0.7)',
                    'rgba(75, 192, 192, 0.7)',
                    'rgba(153, 102, 255, 0.7)',
                    'rgba(255, 159, 64, 0.7)',
                    'rgba(199, 199, 199, 0.7)',
                    'rgba(83, 102, 255, 0.7)',
                    'rgba(40, 159, 64, 0.7)',
                    'rgba(210, 99, 132, 0.7)'
                ],
                borderColor: [
                    'rgba(54, 162, 235, 1)',
                    'rgba(255, 99, 132, 1)',
                    'rgba(255, 206, 86, 1)',
                    'rgba(75, 192, 192, 1)',
                    'rgba(153, 102, 255, 1)',
                    'rgba(255, 159, 64, 1)',
                    'rgba(199, 199, 199, 1)',
                    'rgba(83, 102, 255, 1)',
                    'rgba(40, 159, 64, 1)',
                    'rgba(210, 99, 132, 1)'
                ],
                borderWidth: 1
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    display: false
                },
                title: {
                    display: true,
                    text: 'Jumlah Stok Barang per Kategori',
                    font: {
                        size: 16
                    }
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        precision: 0
                    }
                }
            }
        }
    });
  </script>
</body>
</html>