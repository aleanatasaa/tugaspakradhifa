<?php
require_once 'config.php';
session_start();

// Cek pesan notifikasi
if (isset($_SESSION['message'])) {
    $message = $_SESSION['message'];
    $message_type = $_SESSION['message_type'];
    unset($_SESSION['message']);
    unset($_SESSION['message_type']);
}

// Ambil filter
$search = isset($_GET['search']) ? mysqli_real_escape_string($conn, $_GET['search']) : '';
$status = isset($_GET['status']) ? $_GET['status'] : '';

// Query data dengan filter
$query = "SELECT * FROM barang_hilang WHERE 1=1";

if (!empty($search)) {
    $query .= " AND (nama_barang LIKE '%$search%' 
                OR tempat_hilang LIKE '%$search%' 
                OR deskripsi LIKE '%$search%')";
}

if (!empty($status) && in_array($status, ['hilang', 'ditemukan'])) {
    $query .= " AND status = '$status'";
}

$query .= " ORDER BY tanggal_hilang DESC";
$result = mysqli_query($conn, $query);

// Hitung statistik
$total_hilang = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM barang_hilang WHERE status='hilang'"))['total'];
$total_ditemukan = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM barang_hilang WHERE status='ditemukan'"))['total'];
$total_all = $total_hilang + $total_ditemukan;
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Pelaporan Barang Hilang</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
</head>
<body>
    <div class="container">
        <!-- Header -->
        <div class="header">
            <i class="fas fa-search header-icon"></i>
            <h1>Sistem Pelaporan Barang Hilang</h1>
            <p>Temukan dan laporkan barang hilang di lingkungan kampus</p>
        </div>

        <!-- Navigation -->
        <div class="nav-links">
            <a href="index.php" class="nav-item active">
                <i class="fas fa-home"></i> Beranda
            </a>
            <a href="create.php" class="nav-item">
                <i class="fas fa-plus-circle"></i> Laporkan Barang Hilang
            </a>
            <a href="index.php?status=hilang" class="nav-item">
                <i class="fas fa-exclamation-triangle"></i> Barang Hilang
            </a>
            <a href="index.php?status=ditemukan" class="nav-item">
                <i class="fas fa-check-circle"></i> Barang Ditemukan
            </a>
        </div>

        <!-- Notifikasi -->
        <?php if (isset($message)): ?>
            <div class="message <?php echo $message_type; ?>">
                <i class="fas <?php echo $message_type == 'success' ? 'fa-check-circle' : 'fa-exclamation-circle'; ?>"></i>
                <?php echo $message; ?>
            </div>
        <?php endif; ?>

        <!-- Statistik -->
        <div class="stats-container">
            <div class="stat-card all">
                <i class="fas fa-box-open fa-3x"></i>
                <div class="stat-number"><?php echo $total_all; ?></div>
                <p>Total Laporan</p>
            </div>
            <div class="stat-card hilang">
                <i class="fas fa-exclamation-triangle fa-3x"></i>
                <div class="stat-number"><?php echo $total_hilang; ?></div>
                <p>Masih Hilang</p>
            </div>
            <div class="stat-card ditemukan">
                <i class="fas fa-check-circle fa-3x"></i>
                <div class="stat-number"><?php echo $total_ditemukan; ?></div>
                <p>Sudah Ditemukan</p>
            </div>
        </div>

        <!-- Search dan Filter -->
        <div class="search-filter">
            <form method="GET" class="search-box">
                <i class="fas fa-search"></i>
                <input type="text" name="search" placeholder="Cari barang hilang..." 
                       value="<?php echo htmlspecialchars($search); ?>">
            </form>
            
            <select name="status" class="filter-select" onchange="this.form.submit()" form="filterForm">
                <option value="">Semua Status</option>
                <option value="hilang" <?php echo $status == 'hilang' ? 'selected' : ''; ?>>Hilang</option>
                <option value="ditemukan" <?php echo $status == 'ditemukan' ? 'selected' : ''; ?>>Ditemukan</option>
            </select>
            <form id="filterForm" method="GET" style="display: none;"></form>
        </div>

        <!-- Tabel Data -->
        <div class="table-container">
            <?php if (mysqli_num_rows($result) > 0): ?>
                <table>
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama Barang</th>
                            <th>Kategori</th>
                            <th>Tempat Hilang</th>
                            <th>Tanggal Hilang</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        $no = 1;
                        while ($row = mysqli_fetch_assoc($result)): 
                        ?>
                        <tr>
                            <td><?php echo $no++; ?></td>
                            <td>
                                <strong><?php echo htmlspecialchars($row['nama_barang']); ?></strong><br>
                                <small><?php echo substr($row['deskripsi'], 0, 50); ?>...</small>
                            </td>
                            <td><?php echo htmlspecialchars($row['kategori']); ?></td>
                            <td><?php echo htmlspecialchars($row['tempat_hilang']); ?></td>
                            <td><?php echo date('d/m/Y', strtotime($row['tanggal_hilang'])); ?></td>
                            <td>
                                <span class="status-badge status-<?php echo $row['status']; ?>">
                                    <?php echo $row['status'] == 'hilang' ? 'Hilang' : 'Ditemukan'; ?>
                                </span>
                            </td>
                            <td>
                                <a href="edit.php?id=<?php echo $row['id']; ?>" class="btn-action btn-edit">
                                    <i class="fas fa-edit"></i> Edit
                                </a>
                                <a href="delete.php?id=<?php echo $row['id']; ?>" 
                                   class="btn-action btn-delete"
                                   onclick="return confirm('Apakah Anda yakin ingin menghapus laporan ini?')">
                                    <i class="fas fa-trash"></i> Hapus
                                </a>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            <?php else: ?>
                <div class="empty-state">
                    <i class="fas fa-inbox"></i>
                    <h3>Tidak ada data ditemukan</h3>
                    <p><?php echo empty($search) ? 'Belum ada laporan barang hilang.' : 'Tidak ada hasil untuk pencarian "' . htmlspecialchars($search) . '"'; ?></p>
                    <?php if (!empty($search)): ?>
                        <a href="index.php" class="nav-item" style="margin-top: 20px;">
                            <i class="fas fa-arrow-left"></i> Kembali ke semua laporan
                        </a>
                    <?php endif; ?>
                </div>
            <?php endif; ?>
        </div>

        <!-- Footer -->
        <div class="footer">
            <p>&copy; <?php echo date('Y'); ?> Sistem Pelaporan Barang Hilang - Dibuat dengan PHP & MySQL</p>
            <p>Total: <?php echo $total_all; ?> laporan | Hilang: <?php echo $total_hilang; ?> | Ditemukan: <?php echo $total_ditemukan; ?></p>
        </div>
    </div>

    <script>
        // Auto-hide message after 5 seconds
        setTimeout(() => {
            const message = document.querySelector('.message');
            if (message) {
                message.style.transition = 'opacity 0.5s';
                message.style.opacity = '0';
                setTimeout(() => message.remove(), 500);
            }
        }, 5000);
    </script>
</body>
</html>