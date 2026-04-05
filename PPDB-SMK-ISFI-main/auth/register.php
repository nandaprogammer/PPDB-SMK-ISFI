<?php 
    //KONEKSI DATABASE
    include_once '../config/database.php'; 

    
    // INISIALISASI ERROR DAN SUCCESS MESSAGE
    $message = "";
    $message_class ="";
    
    // PROSES REGISTRASI
    if (($_SERVER['REQUEST_METHOD']) === 'POST') {
        // AMBIL DATA DARI FORM
        $nama = $_POST['nama'];
        $email = $_POST['email'];
        $password = $_POST['password'];
        $password_confirm = $_POST['password_confirm'];
        // VALIDASI DATA
        if (empty($nama) || empty($email) || empty($password) || empty($password_confirm)) {
            $message = "Semua field harus diisi!";
            $message_class = "alert-danger";
        } elseif ($password !== $password_confirm) {
            $message = "Password tidak cocok!";
            $message_class = "alert-danger";
        } else {
            // CEK APAKAH EMAIL SUDAH TERDAFTAR
            $check=$conn->query("SELECT * FROM users WHERE email='$email'");
            if ($check->num_rows > 0) {
                $message = "Email sudah terdaftar!";
                $message_class = "alert-danger";
            } else {
                // ENKRIPSI PASSWORD AGAR LEBIH AMAN
                $pass_hash = password_hash($password, PASSWORD_DEFAULT);
                
                // SIMPAN DATA KE DATABASE
                $insert = $conn->query("INSERT INTO users (nama, email, password, role) VALUES ('$nama','$email','$pass_hash','siswa')");
                // KALAU SUKSES REDIRECT KE HALAMAN LOGIN
                if ($insert) {
                    $message = "Pendaftaran Berhasil! Mengalihkan Ke Login...";
                    $message_class = "alert-success";
                    header("refresh:2;url=login.php");
                // KALAU GAGAL 
                } else {
                    $message = "Terjadi kesalahan :" . $conn->error;
                    $message_class = "alert-danger";
                }
            }
        }
    }
?>

<?php 
$css = "../assets/css/auth.css";
include '../includes/header.php'; 
?>

    <section id="daftar" class="d-flex justify-content-center align-items-center vh-100">
        <div class="card p-4 rounded-3">
            <h2 class="mb-4 fw-semibold"> DAFTAR AKUN SISWA</h2>
            
            <?php if ($message): ?>
                <div class="alert <?php echo $message_class; ?>"><?php echo $message; ?></div>
            <?php endif; ?>

            <form action="" method="POST">
                <div class="mb-3">
                    <label for="nama" class="form-label">Nama Lengkap</label>
                    <input type="text" class="form-control" name="nama" placeholder="Masukkan Nama Lengkap Anda" required>
                </div>
                <div class="mb-3">
                    <label for="email" class="form-label">Email</label>
                    <input type="email" class="form-control" name="email" placeholder="contoh@gmail.com" required>
                </div>
                <div class="mb-3">
                    <label for="password" class="form-label">Password</label>
                    <input type="password" class="form-control" name="password" placeholder="Masukkan Password Anda" required>
                </div>
                <div class="mb-3">
                    <label for="password_confirm" class="form-label">Konfirmasi Password</label>
                    <input type="password" class="form-control" name="password_confirm" placeholder="Masukkan Ulang Password Anda" required>
                </div>
                <div class="text-center mb-3">
                    <button type="submit" class="btn btn-regis btn-lg">Daftar</button>
                </div>
                <p class="text-center mt-3">Sudah punya akun? 
                    <a href="login.php" class="login-link">Login di sini</a>
                </p>
            </form>
        </div>
    </section>

<?php include '../includes/footer.php'; ?>
