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

if (isset($_POST['update']) || isset($_POST['hapus_foto'])) {
    $id = $_POST['id'];
    $nama_barang = mysqli_real_escape_string($conn, $_POST['nama_barang']);
    // Perbaikan: menyesuaikan nama field kategori_barang
    $kategori_barang = $_POST['kategori_barang'];
    // Perbaikan: menyesuaikan nama field jumlah_stok
    $jumlah_stok = $_POST['jumlah_stok'];
    // Perbaikan: menyesuaikan nama field harga_barang
    $harga_barang = $_POST['harga_barang'];
    $tanggal_masuk = $_POST['tanggal_masuk'];
    
    // Query untuk mendapatkan data saat ini
    $query_current = "SELECT foto FROM items WHERE id = $id";
    $result_current = mysqli_query($conn, $query_current);
    $current_data = mysqli_fetch_assoc($result_current);
    $foto_lama = $current_data['foto'];
    
    // Jika tombol hapus foto ditekan
    if (isset($_POST['hapus_foto'])) {
        // Hapus file foto lama jika ada
        if (!empty($foto_lama) && file_exists("uploads/" . $foto_lama)) {
            unlink("uploads/" . $foto_lama);
        }
        
        // Perbaikan: menyesuaikan nama kolom dalam query
        $query = "UPDATE items SET 
                  nama_barang = '$nama_barang', 
                  kategori_barang = $kategori_barang, 
                  jumlah_stok = $jumlah_stok, 
                  harga_barang = $harga_barang, 
                  tanggal_masuk = '$tanggal_masuk', 
                  foto = NULL 
                  WHERE id = $id";
        
        $result = mysqli_query($conn, $query);
        
        if ($result) {
            $_SESSION['success'] = "Foto barang berhasil dihapus!";
        } else {
            $_SESSION['error'] = "Error: " . mysqli_error($conn);
        }
        
        header("Location: index.php");
        exit();
    }
    
    // Proses upload foto baru jika ada
    $foto = $foto_lama; // Default tetap menggunakan foto lama
    if (!empty($_FILES['foto']['name'])) {
        $target_dir = "uploads/";
        $target_file = $target_dir . basename($_FILES["foto"]["name"]);
        $imageFileType = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));
        
        // Check if image file is a actual image or fake image
        $check = getimagesize($_FILES["foto"]["tmp_name"]);
        if ($check !== false) {
            // Generate nama file unik untuk menghindari duplikasi
            $foto = time() . '_' . basename($_FILES["foto"]["name"]);
            $target_file = $target_dir . $foto;
            
            // Upload file
            if (move_uploaded_file($_FILES["foto"]["tmp_name"], $target_file)) {
                // Hapus foto lama jika ada dan berbeda dengan foto baru
                if (!empty($foto_lama) && $foto_lama != $foto && file_exists("uploads/" . $foto_lama)) {
                    unlink("uploads/" . $foto_lama);
                }
            } else {
                $_SESSION['error'] = "Maaf, terjadi kesalahan saat mengupload foto.";
                header("Location: index.php");
                exit();
            }
        } else {
            $_SESSION['error'] = "File yang diupload bukan gambar.";
            header("Location: index.php");
            exit();
        }
    }
    
    // Perbaikan: menyesuaikan nama kolom dalam query update
    $query = "UPDATE items SET 
              nama_barang = '$nama_barang', 
              kategori_barang = $kategori_barang, 
              jumlah_stok = $jumlah_stok, 
              harga_barang = $harga_barang, 
              tanggal_masuk = '$tanggal_masuk', 
              foto = '$foto' 
              WHERE id = $id";
    
    $result = mysqli_query($conn, $query);
    
    if ($result) {
        $_SESSION['success'] = "Data barang berhasil diperbarui!";
    } else {
        $_SESSION['error'] = "Error: " . mysqli_error($conn);
    }
    
    header("Location: index.php");
    exit();
} else {
    // Jika tidak ada data yang dikirim, kembali ke halaman index
    header("Location: index.php");
    exit();
}
?>