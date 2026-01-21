<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: ../auth/login.php");
    exit;
}
include "../config/koneksi.php";

$user_id = $_SESSION['user_id'];

// Ambil semua resep milik user yang login
$query = mysqli_query($conn, "SELECT * FROM recipes WHERE id_user = '$user_id' ORDER BY id_recipe DESC");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Resep Saya - YummyCraft</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">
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

<main class="container" style="max-width: 1000px; margin-top: 30px;">
    <h2 style="margin-bottom: 20px;">Kelola Resep Saya</h2>
    
    <div class="card" style="padding: 20px;">
        <?php if(mysqli_num_rows($query) > 0): ?>
            <table style="width: 100%; border-collapse: collapse; text-align: left;">
                <thead>
                    <tr style="border-bottom: 2px solid #eee;">
                        <th style="padding: 15px;">Gambar</th>
                        <th style="padding: 15px;">Judul Resep</th>
                        <th style="padding: 15px;">Status</th>
                        <th style="padding: 15px; text-align: center;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while($row = mysqli_fetch_assoc($query)): 
                        $img = !empty($row['image']) ? "../uploads/recipes/".$row['image'] : "../assets/img/default-recipe.jpg";
                        $status_color = ($row['status'] == 'published') ? '#4caf50' : '#ffa000';
                        $status_label = ($row['status'] == 'published') ? 'Terbit' : 'Draf';
                    ?>
                    <tr style="border-bottom: 1px solid #f5f5f5;">
                        <td style="padding: 15px;">
                            <img src="<?= $img; ?>" style="width: 80px; height: 60px; object-fit: cover; border-radius: 8px;">
                        </td>
                        <td style="padding: 15px;">
                            <strong style="display: block;"><?= htmlspecialchars($row['title']); ?></strong>
                            <span style="font-size: 12px; color: #999;">Dibuat pada: <?= date('d M Y', strtotime($row['created_at'])); ?></span>
                        </td>
                        <td style="padding: 15px;">
                            <span style="padding: 4px 12px; border-radius: 20px; font-size: 12px; color: white; background: <?= $status_color; ?>;">
                                <?= $status_label; ?>
                            </span>
                        </td>
                        <td style="padding: 15px; text-align: center;">
                            <a href="edit.php?id=<?= $row['id_recipe']; ?>" class="btn" style="background: #e3f2fd; color: #2196f3; padding: 6px 12px; font-size: 13px; margin-right: 5px;" title="Edit/Lanjutkan">
                                <i class="fas fa-edit"></i>
                            </a>
                            <a href="delete.php?id=<?= $row['id_recipe']; ?>" class="btn" style="background: #ffebee; color: #f44336; padding: 6px 12px; font-size: 13px;" onclick="return confirm('Hapus resep ini secara permanen?')" title="Hapus">
                                <i class="fas fa-trash"></i>
                            </a>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        <?php else: ?>
            <div style="text-align: center; padding: 40px;">
                <i class="fas fa-folder-open" style="font-size: 50px; color: #ddd; margin-bottom: 15px;"></i>
                <p style="color: #999;">Kamu belum memiliki resep atau draf.</p>
                <a href="create.php" class="btn btn-primary" style="margin-top: 15px;">Mulai Menulis</a>
            </div>
        <?php endif; ?>
    </div>
</main>

</body>
</html>