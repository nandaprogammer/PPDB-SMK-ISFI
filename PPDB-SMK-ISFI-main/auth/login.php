<?php 
session_start();
    //KONEKSI DATABASE
    include_once '../config/database.php'; 

    // INISIALISASI ERROR DAN SUCCESS MESSAGE
    $message = "";
    $message_class ="";

    

    // PROSES LOGIN
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        // AMBIL DATA DARI FORM
        $email = $_POST['email'];
        $password = $_POST['password'];
        // VALIDASI DATA
        if (empty($email) || empty($password)) {
            $message = "Email dan Password harus diisi!";
            $message_class = "alert-danger";
        } else {
            // CHECK EMAIL DI DATABASE
            $check = $conn->query("SELECT * FROM users WHERE email='$email'");
            if ($check->num_rows === 1) {
                $user = $check->fetch_assoc();
                // VERIFIKASI PASSWORD
                if (password_verify($password, $user['password'])) {

    session_start();
    $_SESSION['user_id'] = $user['id'];
    $_SESSION['user_name'] = $user['nama'];
    $_SESSION['user_email'] = $user['email'];
    $_SESSION['user_role'] = $user['role'];

    // 🔥 AUTO FILTER DI SINI
    if ($user['role'] === 'admin') {
        header("Location: ../admin/dashboard_admin.php");
    } elseif ($user['role'] === 'siswa') {
        header("Location: ../siswa/dashboard_siswa.php");
    } else {
        echo "Role tidak dikenali";
    }

    exit();
                } else {
                    $message = "Password salah!";
                    $message_class = "alert-danger";
                }
            } else {
                $message = "Email tidak ditemukan!";
                $message_class = "alert-danger";
            }
        }
    }

?>

<?php 
$css = "../assets/css/auth.css";
include '../includes/header.php'; 
?>

    <section id="masuk" class="d-flex justify-content-center align-items-center vh-100">
        <div class="card p-4 rounded-3">
            <h2 class="mb-4 fw-semibold"> MASUK AKUN SISWA</h2>
            
            <?php if ($message): ?>
                <div class="alert <?php echo $message_class; ?>"><?php echo $message; ?></div>
            <?php endif; ?>

            <form action="" method="POST">
                <div class="mb-3">
                    <label for="email" class="form-label">Email</label>
                    <input type="email" class="form-control" name="email" placeholder="contoh@gmail.com" required>
                </div>
                <div class="mb-3">
                    <label for="password" class="form-label">Password</label>
                    <input type="password" class="form-control" name="password" placeholder="Masukkan Password Anda" required>
                </div>

                <div class="text-center mb-3">
                    <button type="submit" class="btn btn-regis btn-lg">Masuk</button>
                </div>
                <p class="text-center mt-3">Belum punya akun? 
                    <a href="register.php" class="login-link">Buat Akun di sini</a>
                </p>
            </form>
        </div>
    </section>

<?php include '../includes/footer.php'; ?>