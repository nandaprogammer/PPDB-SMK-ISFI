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

$user_id = $_SESSION['user_id'];

// AMBIL DATA PENDAFTARAN
$queryPendaftaran = $conn->query("SELECT * FROM pendaftaran WHERE user_id='$user_id'");
$dataPendaftaran = $queryPendaftaran->fetch_assoc();

// CEK BERKAS (🔥 INI YANG PENTING)
$dataBerkas = null;
if($dataPendaftaran){
    $cekBerkas = $conn->query("SELECT * FROM berkas WHERE pendaftaran_id='".$dataPendaftaran['id']."'");
    $dataBerkas = $cekBerkas->fetch_assoc();
}

// ==================
// PROSES SIMPAN DATA
// ==================
if(isset($_POST['nisn'])){

    $nisn = $_POST['nisn'];
    $nik = $_POST['nik'];
    $asal_sekolah = $_POST['asal_sekolah'];
    $nama_ortu = $_POST['nama_ortu'];
    $jurusan = $_POST['jurusan'];

    // 🔒 VALIDASI BACKEND
    if (!preg_match('/^\d{10}$/', $nisn)) {
        echo "<script>alert('NISN harus 10 digit angka');</script>";
        exit();
    }

    if (!preg_match('/^\d{16}$/', $nik)) {
        echo "<script>alert('NIK harus 16 digit angka');</script>";
        exit();
    }

    // CEK BIAR TIDAK DOUBLE
    if(!$dataPendaftaran){

        $query = "INSERT INTO pendaftaran 
        (user_id, nisn, nik, asal_sekolah, nama_ortu, jurusan, status) 
        VALUES 
        ('$user_id','$nisn','$nik','$asal_sekolah','$nama_ortu','$jurusan','menunggu')";

        if($conn->query($query)){
            echo "<script>alert('Pendaftaran berhasil');</script>";
            echo "<script>window.location='dashboard_siswa.php';</script>";
        }else{
            echo "<script>alert('Gagal menyimpan data');</script>";
        }

    }else{
        echo "<script>alert('Kamu sudah mendaftar');</script>";
    }
}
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

<div class="hero">
    <h1>Penerimaan Peserta Didik Baru</h1>
    <p>Tahun Ajaran 2026/2027</p>
</div>

<?php if(!$dataPendaftaran): ?>

<!-- FORM -->
<form method="POST" class="ppdb-form">

<h2 class="form-title">PPDB SMK 2026</h2>

<div class="form-group">
    <label>NISN</label>
    <input type="text" name="nisn" minlength="10" maxlength="10" pattern="\d{10}" required>
</div>

<div class="form-group">
    <label>NIK</label>
    <input type="text" name="nik" minlength="16" maxlength="16" pattern="\d{16}" required>
</div>

<div class="form-group">
    <label>Nama Orang Tua</label>
    <input type="text" name="nama_ortu" required>
</div>

<div class="form-group">
    <label>Asal Sekolah</label>
    <input type="text" name="asal_sekolah" required>
</div>

<div class="form-group">
    <label>Jurusan</label>
    <select name="jurusan" required>
        <option value="">-- Pilih Jurusan --</option>
        <option value="FARMASI">FARMASI</option>
        <option value="RPL">RPL</option>
        <option value="TKKR">TKKR</option>
        <option value="DKV">DKV</option>
    </select>
</div>

<div class="form-check">
    <input type="checkbox" required>
    <label>Saya menyatakan data benar</label>
</div>

<button type="submit" class="btn-submit">DAFTAR</button>

</form>

<?php else: ?>

<?php
$status = strtolower($dataPendaftaran['status']);

$bg = '';

if($status == 'lulus'){
    $bg = 'bg-lulus';
}elseif($status == 'tidak lulus'){
    $bg = 'bg-tidak';
}
?>

<!-- SUDAH DAFTAR -->
<div class="sudah-daftar <?= $bg ?>">
    <h4>Kamu sudah melakukan pendaftaran</h4>
    <?php
$status = strtolower($dataPendaftaran['status']);

$class = '';

if($status == 'lulus'){
    $class = 'status-lulus';
}elseif($status == 'tidak lulus'){
    $class = 'status-tidak';
}
?>

<p>Status: 
    <span class="<?= $class ?>">
        <?= ucfirst($status) ?>
    </span>
</p>
</div>

<?php endif; ?>

</div>
</div>

<?php include '../includes/footer.php'; ?>