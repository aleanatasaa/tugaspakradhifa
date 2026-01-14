<?php
require_once 'config.php';
session_start();

// Ambil ID dari URL
if (!isset($_GET['id'])) {
    header('Location: index.php');
    exit();
}

$id = mysqli_real_escape_string($conn, $_GET['id']);

// Ambil data yang akan diedit
$query = "SELECT * FROM barang_hilang WHERE id = '$id'";
$result = mysqli_query($conn, $query);
$data = mysqli_fetch_assoc($result);

if (!$data) {
    $_SESSION['message'] = "Data tidak ditemukan!";
    $_SESSION['message_type'] = 'error';
    header('Location: index.php');
    exit();
}

// Tangani form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Ambil data dari form
    $nama_barang = mysqli_real_escape_string($conn, $_POST['nama_barang']);
    $kategori = mysqli_real_escape_string($conn, $_POST['kategori']);
    $tempat_hilang = mysqli_real_escape_string($conn, $_POST['tempat_hilang']);
    $tanggal_hilang = $_POST['tanggal_hilang'];
    $deskripsi = mysqli_real_escape_string($conn, $_POST['deskripsi']);
    $kontak_pelapor = mysqli_real_escape_string($conn, $_POST['kontak_pelapor']);
    $status = $_POST['status'];

    // Validasi
    if (empty($nama_barang) || empty($tempat_hilang) || empty($tanggal_hilang)) {
        $error = "Harap isi semua field yang wajib diisi!";
    } else {
        // Update data
        $query = "UPDATE barang_hilang SET 
                  nama_barang = '$nama_barang',
                  kategori = '$kategori',
                  tempat_hilang = '$tempat_hilang',
                  tanggal_hilang = '$tanggal_hilang',
                  deskripsi = '$deskripsi',
                  kontak_pelapor = '$kontak_pelapor',
                  status = '$status'
                  WHERE id = '$id'";
        
        if (mysqli_query($conn, $query)) {
            $_SESSION['message'] = "Data berhasil diperbarui!";
            $_SESSION['message_type'] = 'success';
            header('Location: index.php');
            exit();
        } else {
            $error = "Gagal memperbarui data: " . mysqli_error($conn);
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Data Barang Hilang</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
</head>
<body>
    <div class="container">
        <a href="index.php" class="nav-item" style="margin-bottom: 20px; display: inline-block;">
            <i class="fas fa-arrow-left"></i> Kembali ke Beranda
        </a>

        <div class="form-container">
            <div class="form-header">
                <h2><i class="fas fa-edit"></i> Edit Data Barang Hilang</h2>
                <p>ID Laporan: <?php echo $data['id']; ?> | Dilaporkan: <?php echo date('d/m/Y', strtotime($data['tanggal_lapor'])); ?></p>
            </div>

            <?php if (isset($error)): ?>
                <div class="message error">
                    <i class="fas fa-exclamation-circle"></i> <?php echo $error; ?>
                </div>
            <?php endif; ?>

            <form method="POST" action="">
                <div class="form-row">
                    <div class="form-group">
                        <label for="nama_barang"><i class="fas fa-box"></i> Nama Barang *</label>
                        <input type="text" id="nama_barang" name="nama_barang" required 
                               value="<?php echo htmlspecialchars($data['nama_barang']); ?>">
                    </div>

                    <div class="form-group">
                        <label for="kategori"><i class="fas fa-tag"></i> Kategori</label>
                        <select id="kategori" name="kategori" required>
                            <option value="">Pilih Kategori</option>
                            <option value="Elektronik" <?php echo $data['kategori'] == 'Elektronik' ? 'selected' : ''; ?>>Elektronik</option>
                            <option value="Aksesoris" <?php echo $data['kategori'] == 'Aksesoris' ? 'selected' : ''; ?>>Aksesoris</option>
                            <option value="Dokumen" <?php echo $data['kategori'] == 'Dokumen' ? 'selected' : ''; ?>>Dokumen</option>
                            <option value="Pakaian" <?php echo $data['kategori'] == 'Pakaian' ? 'selected' : ''; ?>>Pakaian</option>
                            <option value="Alat Tulis" <?php echo