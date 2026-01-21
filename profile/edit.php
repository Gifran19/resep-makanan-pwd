<?php
session_start();
// Proteksi halaman: harus login
if (!isset($_SESSION['user_id'])) {
    header("Location: ../auth/login.php");
    exit;
}
include "../config/koneksi.php";

$user_id = $_SESSION['user_id'];
$success = "";
$error = "";

// Ambil data user terbaru dari database
$query = mysqli_query($conn, "SELECT * FROM users WHERE id_user = '$user_id'");
$user = mysqli_fetch_assoc($query);

// Logika Update Profil
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name  = mysqli_real_escape_string($conn, $_POST['name']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $new_password = $_POST['new_password'];

    // Update Nama & Email
    $update_query = "UPDATE users SET name='$name', email='$email' WHERE id_user='$user_id'";
    
    if (mysqli_query($conn, $update_query)) {
        $_SESSION['name'] = $name; // Update nama di session agar di dashboard berubah
        $success = "Profil berhasil diperbarui!";
        
        // Jika password diisi, update password juga
        if (!empty($new_password)) {
            $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);
            mysqli_query($conn, "UPDATE users SET password='$hashed_password' WHERE id_user='$user_id'");
            $success = "Profil dan Password berhasil diperbarui!";
        }
    } else {
        $error = "Gagal memperbarui profil.";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Profil - YummyCraft</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body style="background: #f8f9fa;">

<nav>
    <div class="logo">
        <a href="../index.php" style="display:flex; align-items:center; gap:10px;">
            <img src="../assets/img/logo.png" alt="Logo" style="height:32px;">
            <span style="color:var(--primary); font-weight:800;">YummyCraft</span>
        </a>
    </div>
    <div class="nav-action">
        <a href="../dashboard.php" class="btn btn-outline">Kembali ke Dashboard</a>
    </div>
</nav>

<main class="container" style="max-width: 600px; margin-top: 40px;">
    <div class="card" style="padding: 30px;">
        <h2 style="margin-bottom: 20px; text-align: center;">Pengaturan Profil</h2>

        <?php if($success): ?>
            <div style="background: #e8f5e9; color: #2e7d32; padding: 15px; border-radius: 8px; margin-bottom: 20px; text-align: center;">
                <i class="fas fa-check-circle"></i> <?= $success ?>
            </div>
        <?php endif; ?>

        <form action="" method="POST">
            <div class="form-group" style="margin-bottom: 20px;">
                <label style="display:block; margin-bottom: 8px; font-weight: 500;">Nama Lengkap</label>
                <input type="text" name="name" value="<?= htmlspecialchars($user['name']) ?>" required style="width:100%; padding:12px; border:1px solid #ddd; border-radius:8px;">
            </div>

            <div class="form-group" style="margin-bottom: 20px;">
                <label style="display:block; margin-bottom: 8px; font-weight: 500;">Email</label>
                <input type="email" name="email" value="<?= htmlspecialchars($user['email']) ?>" required style="width:100%; padding:12px; border:1px solid #ddd; border-radius:8px;">
            </div>

            <hr style="margin: 30px 0; border: none; border-top: 1px solid #eee;">
            <p style="font-size: 14px; color: #777; margin-bottom: 15px;">Kosongkan password jika tidak ingin diubah.</p>

            <div class="form-group" style="margin-bottom: 25px;">
                <label style="display:block; margin-bottom: 8px; font-weight: 500;">Password Baru</label>
                <input type="password" name="new_password" placeholder="Masukkan password baru" style="width:100%; padding:12px; border:1px solid #ddd; border-radius:8px;">
            </div>

            <button type="submit" class="btn btn-primary" style="width: 100%; padding: 14px;">Simpan Perubahan</button>
        </form>
    </div>
</main>

</body>
</html>