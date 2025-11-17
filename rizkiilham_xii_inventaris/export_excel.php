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

header("Content-Type: application/vnd.ms-excel");
header("Content-Disposition: attachment; filename=Laporan_Inventaris.xls");

echo "<table border='1'>
  <tr style='background-color:#e8e8e8;'>
    <th>No</th>
    <th>Nama Barang</th>
    <th>Kategori</th>
    <th>Jumlah Stok</th>
    <th>Harga Barang</th>
    <th>Tanggal Masuk</th>
  </tr>";

 $no = 1;
while ($d = mysqli_fetch_assoc($data)) {
  echo "<tr>
    <td>".$no++."</td>
    <td>".$d['nama_barang']."</td>
    <td>".$d['nama_kategori']."</td>
    <td>".$d['jumlah_stok']."</td>
    <td>Rp ".number_format($d['harga_barang'], 0, ',', '.')."</td>
    <td>".date('d-m-Y', strtotime($d['tanggal_masuk']))."</td>
  </tr>";
}
echo "</table>";
?>