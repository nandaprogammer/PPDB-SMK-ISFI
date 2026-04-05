<?php 
  $css = "assets/css/index.css";
  include 'includes/header.php'; 
?>

<!-- NAVBAR -->
<nav class="navbar navbar-dark">
  <div class="container">
    <a class="navbar-brand" href="#">
      <img src="assets/img/logo-isfi.png" alt="logo-isfi" height="70">
    </a>
  </div>
</nav>

<!-- HERO -->
<section id="hero" class="vh-100 d-flex align-items-center justify-content-center text-center">
    <div class="p-5">
        <h1 class="fw-bold">Selamat Datang di PPDB SMK ISFI</h1>
        <p class="mb-4">Portal Penerimaan Peserta Didik Baru SMK ISFI</p>
        
        <a href="auth/register.php" class="btn btn-brand-me btn-lg me-3">Daftar</a>
        <a href="auth/login.php" class="btn btn-outline-brand btn-lg">Masuk</a>
    </div>
</section>

<?php include 'includes/footer.php'; ?>