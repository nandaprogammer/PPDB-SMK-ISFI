<?php
session_start();
include_once '../config/database.php'; // 🔥 FIX PATH

// CEK LOGIN
if (!isset($_SESSION['user_id'])) {
    header("Location: ../auth/login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// AMBIL ID PENDAFTARAN
$data = $conn->query("SELECT id FROM pendaftaran WHERE user_id='$user_id'");
$row = $data->fetch_assoc();

// CEK KALO BELUM DAFTAR
if (!$row) {
    $_SESSION['error'] = "Kamu belum daftar PPDB";
    header("Location: siswa/form_ppdb.php");
    exit();
}

$pendaftaran_id = $row['id'];

// CEK APAKAH SUDAH UPLOAD
$cekBerkas = $conn->query("SELECT * FROM berkas WHERE pendaftaran_id='$pendaftaran_id'");
$dataBerkas = $cekBerkas->fetch_assoc();

// PROSES UPLOAD
if (isset($_POST['upload'])) {

    // 🔒 CEGAH UPLOAD DOUBLE
    if($dataBerkas){
        $_SESSION['error'] = "Kamu sudah upload berkas";
        header("Location: siswa/dashboard_siswa.php");
        exit();
    }

    $nilai = $_POST['nilai'];

    // FILE
    $pasfoto = $_FILES['pasfoto']['name'];
    $ijazah = $_FILES['ijazah']['name'];

    $tmp_pasfoto = $_FILES['pasfoto']['tmp_name'];
    $tmp_ijazah = $_FILES['ijazah']['tmp_name'];

    // RENAME FILE
    $pasfoto = time() . '_' . $pasfoto;
    $ijazah = time() . '_' . $ijazah;

    // FOLDER
    $folder = "../assets/upload/";

    // BUAT FOLDER KALO BELUM ADA
    if (!is_dir($folder)) {
        mkdir($folder, 0777, true);
    }

    // UPLOAD FILE
    move_uploaded_file($tmp_pasfoto, $folder . $pasfoto);
    move_uploaded_file($tmp_ijazah, $folder . $ijazah);

    // SIMPAN KE DB
    $conn->query("INSERT INTO berkas 
    (pendaftaran_id, pas_foto, ijazah, nilai) 
    VALUES 
    ('$pendaftaran_id', '$pasfoto', '$ijazah', '$nilai')");

    // UPDATE STATUS
    $conn->query("UPDATE pendaftaran SET status='menunggu' WHERE id='$pendaftaran_id'");

    $_SESSION['success'] = "Upload berhasil";
    header("Location: dashboard_siswa.php");
    exit();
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
</div>

<!-- CONTENT -->
<div class="content-area">

<div class="hero">
    <h1>Upload Berkas</h1>
    <p>Lengkapi data pendaftaran</p>
</div>

<?php if($dataBerkas): ?>
    <div class="sudah-daftar">
        <h4>Berkas sudah diupload ✔️</h4>
        <p>Tunggu hasil seleksi dari admin</p>
    </div>
<?php else: ?>

<form method="POST" enctype="multipart/form-data" class="ppdb-form">

    <h2 class="form-title">Upload Dokumen</h2>

    <div class="form-group">
        <label>Pas Photo</label>
        <input type="file" name="pasfoto" required>
    </div>

    <div class="form-group">
        <label>Foto Ijazah</label>
        <input type="file" name="ijazah" required>
    </div>

    <div class="form-group">
        <label>Nilai Rata-rata (Semester 1-5)</label>
        <input type="number" step="0.01" name="nilai" required>
    </div>

    <button type="submit" name="upload" class="btn-submit">UPLOAD</button>

</form>

<?php endif; ?>

</div>
</div>

<?php include '../includes/footer.php'; ?>