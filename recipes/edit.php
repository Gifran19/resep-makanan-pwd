<?php
include "../config/database.php";
include "../auth/auth_check.php";

$id = $_GET['id'];

// Mengambil data resep berdasarkan ID dan User yang sedang login
$stmt = $conn->prepare("
    SELECT * FROM recipes
    WHERE id_recipe = ? AND id_user = ?
");
$stmt->bind_param("ii", $id, $_SESSION['user_id']);
$stmt->execute();
$r = $stmt->get_result()->fetch_assoc();

// Jika resep tidak ditemukan atau bukan milik user tersebut
if (!$r) {
    header("Location: ../dashboard.php");
    exit;
}

$cats = $conn->query("SELECT * FROM categories");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Resep - YummyCraft</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        /* CSS Tambahan khusus halaman edit agar lebih rapi */
        body { background-color: #f9f9f9; }
        .edit-container { max-width: 700px; margin: 50px auto; padding: 20px; }
        .edit-card { background: #fff; padding: 40px; border-radius: 15px; box-shadow: 0 10px 25px rgba(0,0,0,0.05); }
        .form-group { margin-bottom: 20px; }
        label { display: block; margin-bottom: 8px; font-weight: 600; color: #444; }
        input[type="text"], select, textarea {
            width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: 8px; font-family: 'Poppins', sans-serif;
        }
        textarea { resize: vertical; }
        .btn-group { display: flex; gap: 10px; margin-top: 30px; }
        .preview-img { width: 100px; height: 100px; object-fit: cover; border-radius: 8px; margin-top: 10px; border: 1px solid #eee; }
    </style>
</head>
<body>

<div class="edit-container">
    <div class="edit-card">
        <h2 style="margin-bottom: 25px; color: var(--primary);"><i class="fas fa-edit"></i> Edit Resep</h2>
        
        <form method="POST" action="update.php" enctype="multipart/form-data">
            <input type="hidden" name="id" value="<?= $r['id_recipe'] ?>">

            <div class="form-group">
                <label>Judul Resep</label>
                <input type="text" name="title" value="<?= htmlspecialchars($r['title']) ?>" placeholder="Contoh: Nasi Goreng Spesial" required>
            </div>

            <div class="form-group">
                <label>Kategori</label>
                <select name="id_category">
                    <?php while ($c = $cats->fetch_assoc()): ?>
                        <option value="<?= $c['id_category'] ?>"
                            <?= $c['id_category'] == $r['id_category'] ? 'selected' : '' ?>>
                            <?= $c['category_name'] ?>
                        </option>
                    <?php endwhile; ?>
                </select>
            </div>

            <div class="form-group">
                <label>Bahan-bahan (Pisahkan dengan Enter)</label>
                <textarea name="description" rows="6" placeholder="Masukkan daftar bahan..."><?= htmlspecialchars($r['description']) ?></textarea>
            </div>

            <div class="form-group">
                <label>Langkah-langkah (Pisahkan dengan Enter)</label>
                <textarea name="instructions" rows="6" placeholder="Masukkan cara memasak..."><?= htmlspecialchars($r['instructions']) ?></textarea>
            </div>

            <div class="form-group">
                <label>Foto Masakan</label>
                <input type="file" name="image" accept="image/*">
                <?php if ($r['image']): ?>
                    <p style="font-size: 12px; color: #888; margin-top: 10px;">Foto saat ini:</p>
                    <img src="../uploads/recipes/<?= $r['image'] ?>" class="preview-img">
                <?php endif; ?>
            </div>

            <div class="btn-group">
                <button type="submit" class="btn btn-primary" style="flex: 2; padding: 15px;">Simpan Perubahan</button>
                <a href="../dashboard.php" class="btn btn-outline" style="flex: 1; padding: 15px; text-align: center; text-decoration: none;">Batal</a>
            </div>
        </form>
    </div>
</div>

</body>
</html>