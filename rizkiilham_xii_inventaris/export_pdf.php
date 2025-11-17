<?php
include 'config.php';

 $search = $_GET['search'] ?? '';
 $kategori = $_GET['kategori'] ?? '';

 $where = "WHERE 1";
if (!empty($search)) {
  $s = mysqli_real_escape_string($conn, $search);
  $where .= " AND items.nama_barang LIKE '%$s%'";
}
if (!empty($kategori)) {
  $k = mysqli_real_escape_string($conn, $kategori);
  $where .= " AND items.kategori_barang='$k'";
}

 $query = "SELECT items.*, categories.nama_kategori 
          FROM items 
          JOIN categories ON items.kategori_barang = categories.id 
          $where 
          ORDER BY items.id ASC";
 $data = mysqli_query($conn, $query);
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Cetak Laporan Inventaris</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <style>
    :root {
      --primary-color: #0d6efd;
      --secondary-color: #6c757d;
      --light-bg: #f8f9fb;
      --dark-bg: #121212;
      --light-text: #212529;
      --dark-text: #f1f1f1;
    }
    
    body { 
      font-family: 'Poppins', sans-serif;
      background-color: #f8f9fa;
      color: #333;
    }
    
    .report-header {
      background: linear-gradient(135deg, var(--primary-color), #0056b3);
      color: white;
      padding: 25px;
      border-radius: 12px 12px 0 0;
      position: relative;
      overflow: hidden;
    }
    
    .report-header::before {
      content: "";
      position: absolute;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" width="100" height="100" viewBox="0 0 100 100"><rect width="100" height="100" fill="none"/><path d="M0,0 L100,100 M0,100 L100,0" stroke="rgba(255,255,255,0.1)" stroke-width="2"/></svg>');
      opacity: 0.3;
    }
    
    .report-header h2 {
      margin: 0;
      font-weight: 700;
      position: relative;
      z-index: 2;
      display: flex;
      align-items: center;
    }
    
    .report-header i {
      margin-right: 15px;
      font-size: 2rem;
    }
    
    .report-info {
      background-color: white;
      padding: 20px;
      border-radius: 0 0 12px 12px;
      box-shadow: 0 4px 12px rgba(0,0,0,0.08);
      margin-bottom: 25px;
    }
    
    .report-container {
      background-color: white;
      border-radius: 12px;
      overflow: hidden;
      box-shadow: 0 5px 15px rgba(0,0,0,0.08);
      margin-bottom: 25px;
    }
    
    .table {
      margin-bottom: 0;
    }
    
    .table thead th {
      background-color: #f1f5f9;
      border-bottom: 2px solid #dee2e6;
      font-weight: 600;
      color: #495057;
    }
    
    .table tbody tr:nth-of-type(odd) {
      background-color: rgba(248, 249, 250, 0.5);
    }
    
    .table tbody tr:hover {
      background-color: rgba(13, 110, 253, 0.05);
    }
    
    .table td, .table th {
      padding: 12px 15px;
      vertical-align: middle;
    }
    
    .btn-print {
      background: linear-gradient(45deg, var(--primary-color), #0056b3);
      color: white;
      border: none;
      border-radius: 8px;
      padding: 10px 20px;
      font-weight: 600;
      transition: all 0.3s;
      box-shadow: 0 4px 6px rgba(13, 110, 253, 0.3);
    }
    
    .btn-print:hover {
      transform: translateY(-3px);
      box-shadow: 0 6px 12px rgba(13, 110, 253, 0.4);
      background: linear-gradient(45deg, #0056b3, var(--primary-color));
      color: white;
    }
    
    .report-footer {
      text-align: center;
      margin-top: 30px;
      color: #6c757d;
      font-size: 0.9rem;
    }
    
    .no-data {
      text-align: center;
      padding: 30px;
      color: #6c757d;
    }
    
    .no-data i {
      font-size: 3rem;
      margin-bottom: 15px;
      color: #dee2e6;
    }
    
    @media print {
      body { 
        background-color: white; 
        padding: 0;
        margin: 0;
      }
      
      .no-print { 
        display: none !important; 
      }
      
      .report-container {
        box-shadow: none;
        border-radius: 0;
        border: 1px solid #dee2e6;
      }
      
      .report-header {
        border-radius: 0;
        background: linear-gradient(135deg, var(--primary-color), #0056b3) !important;
        -webkit-print-color-adjust: exact;
        color-adjust: exact;
      }
      
      .report-info {
        border-radius: 0;
        border: 1px solid #dee2e6;
        border-top: none;
      }
      
      .table thead th {
        background-color: #f1f5f9 !important;
        -webkit-print-color-adjust: exact;
        color-adjust: exact;
      }
      
      .table tbody tr:nth-of-type(odd) {
        background-color: rgba(248, 249, 250, 0.5) !important;
        -webkit-print-color-adjust: exact;
        color-adjust: exact;
      }
    }
    
    @media (max-width: 768px) {
      .table-responsive {
        font-size: 0.85rem;
      }
      
      .report-header h2 {
        font-size: 1.5rem;
      }
      
      .report-header i {
        font-size: 1.5rem;
      }
    }
  </style>
</head>
<body>

<div class="container mt-4">
  
  <div class="report-header">
    <h2>
      <i class="fas fa-file-invoice"></i>
      Laporan Inventaris Barang
    </h2>
  </div>
  
  
  <div class="report-info">
    <div class="row">
      <div class="col-md-6">
        <p class="mb-1"><strong>Tanggal Cetak:</strong> <?= date('d/m/Y H:i:s'); ?></p>
        <p class="mb-0"><strong>Dicetak Oleh:</strong> <?= $_SESSION['fullname'] ?? 'Admin'; ?></p>
      </div>
      <div class="col-md-6 text-md-end">
        <p class="mb-1"><strong>Filter Pencarian:</strong> <?= !empty($search) ? htmlspecialchars($search) : 'Semua'; ?></p>
        <p class="mb-0"><strong>Filter Kategori:</strong> 
          <?php 
            if (!empty($kategori)) {
              $katQuery = "SELECT nama_kategori FROM categories WHERE id = '$kategori'";
              $katResult = mysqli_query($conn, $katQuery);
              $katData = mysqli_fetch_assoc($katResult);
              echo htmlspecialchars($katData['nama_kategori'] ?? '');
            } else {
              echo 'Semua Kategori';
            }
          ?>
        </p>
      </div>
    </div>
  </div>
  

  <div class="d-flex justify-content-end mb-3 no-print">
    <button onclick="window.print()" class="btn btn-print">
      <i class="fas fa-print me-2"></i> Cetak Laporan
    </button>
  </div>
  

  <div class="report-container">
    <div class="table-responsive">
      <table class="table table-hover">
        <thead>
          <tr>
            <th class="text-center" style="width: 5%;">No</th>
            <th style="width: 25%;">Nama Barang</th>
            <th style="width: 15%;">Kategori</th>
            <th class="text-center" style="width: 10%;">Stok</th>
            <th style="width: 20%;">Harga</th>
            <th style="width: 15%;">Tanggal Masuk</th>
          </tr>
        </thead>
        <tbody>
          <?php
          if (mysqli_num_rows($data) > 0):
            $no = 1;
            while ($d = mysqli_fetch_assoc($data)):
          ?>
          <tr>
            <td class="text-center"><?= $no++; ?></td>
            <td><?= htmlspecialchars($d['nama_barang']); ?></td>
            <td><?= htmlspecialchars($d['nama_kategori']); ?></td>
            <td class="text-center">
              <span class="badge bg-primary rounded-pill px-3 py-1"><?= $d['jumlah_stok']; ?></span>
            </td>
            <td>Rp <?= number_format($d['harga_barang'], 0, ',', '.'); ?></td>
            <td><?= date('d-m-Y', strtotime($d['tanggal_masuk'])); ?></td>
          </tr>
          <?php endwhile; else: ?>
          <tr>
            <td colspan="6" class="no-data">
              <i class="fas fa-inbox"></i>
              <p class="mb-0 mt-2">Tidak ada data ditemukan</p>
            </td>
          </tr>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>
  

  <div class="report-footer">
    <p class="mb-0">© <?= date('Y'); ?> Sistem Manajemen Inventaris Barang</p>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>