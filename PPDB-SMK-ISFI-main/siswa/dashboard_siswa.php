<?php 
session_start();
include_once '../config/database.php';

// CEK LOGIN
if (!isset($_SESSION['user_id'])) {
    header("Location: ../auth/login.php");
    exit();
}

// CEK ROLE
if ($_SESSION['user_role'] !== 'siswa') {
    header("Location: ../auth/login.php");
    exit();
}

// AMBIL DATA
$user_id = $_SESSION['user_id'];

$queryPendaftaran = $conn->query("SELECT * FROM pendaftaran WHERE user_id='$user_id'");
$dataPendaftaran = $queryPendaftaran->fetch_assoc();

$status = $dataPendaftaran['status'] ?? null;
?>

<?php
$css = "../assets/css/siswa.css";
include '../includes/header.php';
?>

<div class="layout">

<!-- SIDEBAR -->
<div class="sidebar">
    <div class="logo-area">
        <img src="../assets/img/logo-isfi.png" class="logo">
        <h5>SMKS ISFI</h5>
    </div>

    <ul class="menu">
        <li><a href="dashboard_siswa.php">Beranda</a></li>
        <li><a href="form_ppdb.php">Alur</a></li>
    </ul>

    <a href="../auth/logout.php" class="btn-logout">Logout</a>
</div>

<!-- CONTENT -->
<div class="content-area">

<h2 class="title">Beranda</h2>
<p class="subtitle">Semua informasi yang kamu butuhkan ada disini</p>

<div class="card-info">
<div><b>No. Pendaftaran</b><br> <?= $dataPendaftaran['id'] ?? '-' ?></div>
<div><b>Nama</b><br> <?= $_SESSION['user_name'] ?? '-' ?></div>
<div><b>Email</b><br> <?= $_SESSION['user_email'] ?? '-' ?></div>

<div><b>Nama Orang Tua</b><br> <?= $dataPendaftaran['nama_ortu'] ?? '-' ?></div>
<div><b>Asal Sekolah</b><br> <?= $dataPendaftaran['asal_sekolah'] ?? '-' ?></div>
<div><b>Jurusan</b><br> <?= $dataPendaftaran['jurusan'] ?? '-' ?></div>
</div>

<!-- STEP -->
<div class="alur-steps">

<div class="step <?= $dataPendaftaran ? 'active' : '' ?>">
    <div class="circle">1</div>
    <p>Isi Data</p>
</div>

<div class="step <?= $dataPendaftaran ? 'active' : '' ?>">
    <div class="circle">2</div>
    <p>Upload Data Dan Berkas</p>
</div>

<div class="step <?= ($status == 'lulus' || $status == 'tidak lulus') ? 'active' : '' ?>">
    <div class="circle">3</div>
    <p>Pengumuman</p>
</div>

</div>

<!-- 🔥 TOMBOL KE ALUR -->
<?php if($status == 'lulus' || $status == 'tidak lulus'): ?>
    <div style="margin-top:20px;">
        <a href="form_ppdb.php" class=" btn-outline btn-submit">
            Lihat Alur / Detail
        </a>
    </div>
<?php endif; ?>

</div>
</div>

<?php include '../includes/footer.php'; ?>