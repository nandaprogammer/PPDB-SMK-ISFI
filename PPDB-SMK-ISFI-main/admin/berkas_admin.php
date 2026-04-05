<?php
session_start();
include_once '../config/database.php';

// CEK LOGIN
if (!isset($_SESSION['user_id'])) {
    header("Location: ../auth/login.php");
    exit();
}

// CEK ROLE
if ($_SESSION['user_role'] !== 'admin') {
    header("Location: ../auth/login.php");
    exit();
}

// CEK ID
if (!isset($_GET['id'])) {
    echo "ID tidak ditemukan!";
    exit();
}

$id = $_GET['id'];

// QUERY (SUDAH JOIN KE BERKAS)
$query = $conn->query("
    SELECT 
        p.*, 
        u.nama, 
        u.email, 
        b.pas_foto, 
        b.ijazah, 
        b.nilai
    FROM pendaftaran p
    JOIN users u ON p.user_id = u.id
    LEFT JOIN berkas b ON b.pendaftaran_id = p.id
    WHERE p.id = '$id'
");

$data = $query->fetch_assoc();

if (!$data) {
    echo "Data tidak ditemukan!";
    exit();
}
?>

<?php
$css = "../assets/css/admin.css";
include '../includes/header.php';
?>

<div class="layout">

    <!-- SIDEBAR -->
    <div class="sidebar">
        <div class="logo-area">
            <img src="../assets/img/logo-isfi.png" class="logo">
            <h5>Panel Admin</h5>
            <h5>SMKS ISFI</h5>
        </div>

        <ul class="menu">
            <li><a href="dashboard_admin.php">Dashboard</a></li>
        </ul>

        <a href="../auth/logout.php" class="btn-logout">Logout</a>
    </div>

    <!-- CONTENT -->
    <div class="content-area">

        <div class="card-detail">

            <h2 class="title-detail">Detail Pendaftar</h2>

            <div class="grid-detail">

                <!-- DATA -->
                <div class="box data-box">
                    <h3>Data Siswa</h3>

                    <div class="info"><span>Nama</span><p><?= $data['nama'] ?></p></div>
                    <div class="info"><span>Email</span><p><?= $data['email'] ?></p></div>
                    <div class="info"><span>NISN</span><p><?= $data['nisn'] ?></p></div>
                    <div class="info"><span>Sekolah</span><p><?= $data['asal_sekolah'] ?></p></div>
                    <div class="info"><span>Jurusan</span><p><?= $data['jurusan'] ?></p></div>
                    <div class="info"><span>Nilai</span><p><?= $data['nilai'] ?? '-' ?></p></div>
                </div>

                <!-- BERKAS -->
                <div class="box file-box">

                    <h3>Berkas</h3>

                    <div class="file-row">

                        <div class="file-item">
                            <p>Pas Foto</p>
                            <?php if (!empty($data['pas_foto'])): ?>
                                <img src="../assets/upload/<?= $data['pas_foto'] ?>">
                            <?php else: ?>
                                <span class="empty">Tidak ada</span>
                            <?php endif; ?>
                        </div>

                        <div class="file-item">
                            <p>Ijazah</p>
                            <?php if (!empty($data['ijazah'])): ?>
                                <img src="../assets/upload/<?= $data['ijazah'] ?>">
                            <?php else: ?>
                                <span class="empty">Tidak ada</span>
                            <?php endif; ?>
                        </div>

                    </div>

                </div>

            </div>

            <!-- 🔥 TOMBOL DI BAWAH -->
            <div class="bottom-action">
                <a href="dashboard_admin.php" class="btn-back">Kembali</a>
            </div>

        </div>

    </div>

</div>

<?php include '../includes/footer.php'; ?>