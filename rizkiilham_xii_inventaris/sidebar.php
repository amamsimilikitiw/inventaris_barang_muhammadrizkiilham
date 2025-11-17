<?php
?>


<button class="sidebar-toggle" id="sidebarToggle">
    <i class="fas fa-bars"></i>
</button>

<div class="sidebar" id="sidebar">
    <div class="sidebar-header">
        <h3><i class="fas fa-warehouse me-2"></i>Inventaris</h3>
        <p>Sistem Manajemen Barang</p>
        <div class="user-info">
            <i class="fas fa-user-circle"></i>
            <?= htmlspecialchars($_SESSION['username'] ?? $_SESSION['nama'] ?? 'User'); ?> 
            <span class="badge bg-warning text-dark ms-2">
                <?php 
                echo isset($_SESSION['role']) ? htmlspecialchars($_SESSION['role']) : 'User'; 
                ?>
            </span>
        </div>
    </div>
    
    <div class="sidebar-menu">
        <ul class="nav flex-column">
            <li class="nav-item">
                <a class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'index.php' ? 'active' : ''; ?>" href="index.php">
                    <i class="fas fa-tachometer-alt"></i>
                    <span>Dashboard</span>
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'tambah_barang.php' ? 'active' : ''; ?>" href="tambah_barang.php">
                    <i class="fas fa-plus-circle"></i>
                    <span>Tambah Barang</span>
                </a>
            </li>
            <li class="nav-item">
    <a class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'kategori.php' ? 'active' : ''; ?>" href="kategori.php">
        <i class="fas fa-layer-group"></i>
        <span>Kelola Kategori</span>
    </a>
</li>

<li class="nav-item">
    <a class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'detail_barang.php' ? 'active' : ''; ?>" href="detail_barang.php">
        <i class="fas fa-info-circle"></i>
        <span>Detail Barang</span>
    </a>
</li>

            <li class="nav-item">
                <a class="nav-link" href="logout.php">
                    <i class="fas fa-sign-out-alt"></i>
                    <span>Logout</span>
                </a>
            </li>
        </ul>
    </div>
</div>