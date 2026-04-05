<?php
session_start();
include_once '../config/database.php';

// =====================
// CEK LOGIN
// =====================
if (!isset($_SESSION['user_id'])) {
    header("Location: ../auth/login.php");
    exit();
}

if ($_SESSION['user_role'] !== 'admin') {
    header("Location: ../auth/login.php");
    exit();
}

if(isset($_GET['hapus'])){

    $id = intval($_GET['hapus']);

    // ambil user_id & file
    $ambil = $conn->query("
        SELECT p.user_id, b.pas_foto, b.ijazah
        FROM pendaftaran p
        LEFT JOIN berkas b ON b.pendaftaran_id = p.id
        WHERE p.id='$id'
    ");

    $data = $ambil->fetch_assoc();

    // =====================
    // HAPUS FILE
    // =====================
    if(!empty($data['pas_foto']) && file_exists("../assets/upload/".$data['pas_foto'])){
        unlink("../assets/upload/".$data['pas_foto']);
    }

    if(!empty($data['ijazah']) && file_exists("../assets/upload/".$data['ijazah'])){
        unlink("../assets/upload/".$data['ijazah']);
    }

    // =====================
    // HAPUS USER (CASCADE JALAN)
    // =====================
    if(!$conn->query("DELETE FROM users WHERE id='".$data['user_id']."'")){
        die("Error: " . $conn->error);
    }

    header("Location: dashboard_admin.php");
    exit();
}

// =====================
// UPDATE STATUS
// =====================
if(isset($_GET['status']) && isset($_GET['id'])){
    $id = intval($_GET['id']);
    $status = $_GET['status'];

    if($status == 'tidak_lulus'){
        $status = 'tidak lulus';
    }

    $conn->query("UPDATE pendaftaran SET status='$status' WHERE id='$id'");
    header("Location: dashboard_admin.php");
    exit();
}

// =====================
// AMBIL DATA
// =====================
$data = $conn->query("
    SELECT p.*, u.nama, u.email 
    FROM pendaftaran p
    JOIN users u ON p.user_id = u.id
    ORDER BY p.id DESC
");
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

        <h2>Data Pendaftar</h2>

        <table class="table-admin">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama</th>
                    <th>NISN</th>
                    <th>Sekolah</th>
                    <th>Jurusan</th>
                    <th>Status</th>
                    <th>Berkas</th>
                    <th>Hasil Akhir</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>
                <?php $no=1; while($row = $data->fetch_assoc()): ?>
                <tr>
                    <td><?= $no++ ?></td>
                    <td><?= $row['nama'] ?></td>
                    <td><?= $row['nisn'] ?></td>
                    <td><?= $row['asal_sekolah'] ?></td>
                    <td><?= $row['jurusan'] ?></td>

                    <td>
                        <span class="status <?= str_replace(' ','_', strtolower($row['status'])) ?>">
                            <?= $row['status'] ?>
                        </span>
                    </td>

                    <td>
                        <a href="berkas_admin.php?id=<?= $row['id'] ?>" class="btn btn-warning">Lihat</a>
                    </td>

                    <td>
                        <a href="?id=<?= $row['id'] ?>&status=menunggu" class="btn btn-warning">Menunggu</a>
                        <a href="?id=<?= $row['id'] ?>&status=lulus" class="btn btn-success">Lulus</a>
                        <a href="?id=<?= $row['id'] ?>&status=tidak_lulus" class="btn btn-danger">Tidak Lulus</a>
                    </td>

                    <td>
                        <a href="?hapus=<?= $row['id'] ?>" 
                           class="btn btn-danger"
                           onclick="return confirm('Yakin mau hapus data ini?')">
                           Hapus
                        </a>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>

    </div>

</div>

<?php include '../includes/footer.php'; ?>