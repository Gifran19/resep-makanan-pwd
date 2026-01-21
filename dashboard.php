<?php 
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: auth/login.php");
    exit;
}
include "config/koneksi.php";

$user_id = $_SESSION['user_id'];

// Hitung Resep Saya
$q_resep = mysqli_query($conn, "SELECT COUNT(*) as total FROM recipes WHERE id_user = '$user_id'");
$total_resep = mysqli_fetch_assoc($q_resep)['total'];

// Hitung Favorit
$q_fav = mysqli_query($conn, "SELECT COUNT(*) as total FROM favorites WHERE id_user = '$user_id'");
$total_fav = mysqli_fetch_assoc($q_fav)['total'];

// Hitung Komentar
$q_com = mysqli_query($conn, "SELECT COUNT(*) as total FROM comments WHERE id_user = '$user_id'");
$total_com = mysqli_fetch_assoc($q_com)['total'];
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - YummyCraft</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body class="bg-light">

<nav>
    <div class="logo">
        <a href="index.php" style="display:flex; align-items:center; gap:10px;">
            <img src="assets/img/logo.png" alt="Logo">
            <span style="color:var(--primary); font-weight:800;">YummyCraft</span>
        </a>
    </div>
    <div class="nav-action">
        <a href="index.php" class="btn">Beranda</a>
        <a href="auth/logout.php" class="btn btn-outline">Logout</a>
    </div>
</nav>

<main class="container">
    <section class="hero-section" style="padding: 40px 0; text-align: left;">
        <h1 style="font-size: 28px;">Halo, <?= $_SESSION['name']; ?>! 👋</h1>
        <p style="color: #666;">Selamat datang di dapur digitalmu. Apa yang ingin kamu masak hari ini?</p>
    </section>

    <div class="grid-auto" style="grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); margin-bottom: 40px;">
        
        <div class="card" style="padding: 20px; border-left: 5px solid var(--primary);">
            <i class="fas fa-utensils" style="font-size: 24px; color: var(--primary); margin-bottom: 10px;"></i>
            <h3 style="font-size: 24px; margin: 5px 0;"><?= $total_resep; ?></h3>
            <p style="font-size: 14px; color: #777;">Resep Saya</p>
        </div>

        <div class="card" style="padding: 20px; border-left: 5px solid #4caf50;">
            <i class="fas fa-heart" style="font-size: 24px; color: #4caf50; margin-bottom: 10px;"></i>
            <h3 style="font-size: 24px; margin: 5px 0;"><?= $total_fav; ?></h3>
            <p style="font-size: 14px; color: #777;">Favorit</p>
        </div>

        <div class="card" style="padding: 20px; border-left: 5px solid #2196f3;">
            <i class="fas fa-comment" style="font-size: 24px; color: #2196f3; margin-bottom: 10px;"></i>
            <h3 style="font-size: 24px; margin: 5px 0;"><?= $total_com; ?></h3>
            <p style="font-size: 14px; color: #777;">Komentar</p>
        </div>

    </div>

    <h3 class="section-title">Menu Pengelola</h3>
    <div class="grid-auto">
        <a href="recipes/create.php" class="card" style="padding: 30px; text-align: center; border: 2px dashed #ddd; background: #fafafa;">
            <div style="background: #fff3e0; width: 60px; height: 60px; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 15px;">
                <i class="fas fa-plus" style="color: var(--primary); font-size: 20px;"></i>
            </div>
            <h4 style="margin-bottom: 5px;">Tambah Resep</h4>
            <p style="font-size: 13px; color: #888;">Bagikan inspirasi masakan barumu</p>
        </a>

        <a href="recipes/manage.php" class="card" style="padding: 30px; text-align: center;">
            <div style="background: #e8f5e9; width: 60px; height: 60px; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 15px;">
                <i class="fas fa-tasks" style="color: #4caf50; font-size: 20px;"></i>
            </div>
            <h4 style="margin-bottom: 5px;">Kelola Resep</h4>
            <p style="font-size: 13px; color: #888;">Edit atau hapus resep yang sudah ada</p>
        </a>

        <a href="profile/edit.php" class="card" style="padding: 30px; text-align: center;">
            <div style="background: #e3f2fd; width: 60px; height: 60px; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 15px;">
                <i class="fas fa-user-cog" style="color: #2196f3; font-size: 20px;"></i>
            </div>
            <h4 style="margin-bottom: 5px;">Pengaturan Akun</h4>
            <p style="font-size: 13px; color: #888;">Ubah informasi profil dan keamanan</p>
        </a>
    </div>

</main>

<?php include "footer.php"; ?>
</body>
</html>