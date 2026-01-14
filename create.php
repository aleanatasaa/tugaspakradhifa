<?php
require_once 'config.php';
session_start();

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
        // Insert data ke database
        $query = "INSERT INTO barang_hilang (nama_barang, kategori, tempat_hilang, tanggal_hilang, deskripsi, kontak_pelapor, status) 
                  VALUES ('$nama_barang', '$kategori', '$tempat_hilang', '$tanggal_hilang', '$deskripsi', '$kontak_pelapor', '$status')";
        
        if (mysqli_query($conn, $query)) {
            $_SESSION['message'] = "Laporan barang hilang berhasil ditambahkan!";
            $_SESSION['message_type'] = 'success';
            header('Location: index.php');
            exit();
        } else {
            $error = "Gagal menambahkan laporan: " . mysqli_error($conn);
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporkan Barang Hilang</title>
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
                <h2><i class="fas fa-plus-circle"></i> Laporkan Barang Hilang</h2>
                <p>Isi formulir di bawah untuk melaporkan barang hilang</p>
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
                               placeholder="Contoh: Dompet, Kunci, HP, dll.">
                    </div>

                    <div class="form-group">
                        <label for="kategori"><i class="fas fa-tag"></i> Kategori</label>
                        <select id="kategori" name="kategori" required>
                            <option value="">Pilih Kategori</option>
                            <option value="Elektronik">Elektronik</option>
                            <option value="Aksesoris">Aksesoris</option>
                            <option value="Dokumen">Dokumen</option>
                            <option value="Pakaian">Pakaian</option>
                            <option value="Alat Tulis">Alat Tulis</option>
                            <option value="Kendaraan">Kendaraan</option>
                            <option value="Lainnya">Lainnya</option>
                        </select>
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="tempat_hilang"><i class="fas fa-map-marker-alt"></i> Tempat Hilang *</label>
                        <input type="text" id="tempat_hilang" name="tempat_hilang" required 
                               placeholder="Contoh: Lab Komputer, Perpustakaan, Kantin">
                    </div>

                    <div class="form-group">
                        <label for="tanggal_hilang"><i class="fas fa-calendar-alt"></i> Tanggal Hilang *</label>
                        <input type="date" id="tanggal_hilang" name="tanggal_hilang" required 
                               value="<?php echo date('Y-m-d'); ?>">
                    </div>
                </div>

                <div class="form-group">
                    <label for="deskripsi"><i class="fas fa-file-alt"></i> Deskripsi Lengkap *</label>
                    <textarea id="deskripsi" name="deskripsi" rows="4" required 
                              placeholder="Deskripsikan barang secara detail (warna, merek, ciri khusus, dll.)"></textarea>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="kontak_pelapor"><i class="fas fa-phone"></i> Kontak Pelapor *</label>
                        <input type="text" id="kontak_pelapor" name="kontak_pelapor" required 
                               placeholder="Contoh: 081234567890 atau email@example.com">
                    </div>

                    <div class="form-group">
                        <label for="status"><i class="fas fa-info-circle"></i> Status</label>
                        <select id="status" name="status" required>
                            <option value="hilang">Hilang</option>
                            <option value="ditemukan">Sudah Ditemukan</option>
                        </select>
                    </div>
                </div>

                <button type="submit" class="btn-submit">
                    <i class="fas fa-paper-plane"></i> Kirim Laporan
                </button>
            </form>
        </div>

        <div class="footer">
            <p>&copy; <?php echo date('Y'); ?> Sistem Pelaporan Barang Hilang</p>
        </div>
    </div>

    <script>
        // Set min date to today
        document.getElementById('tanggal_hilang').max = new Date().toISOString().split('T')[0];
    </script>
</body>
</html>