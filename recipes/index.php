<?php
require '../config/database.php';

// AMBIL 'id' BUKAN 'category'
$id_cat = $_GET['id'] ?? ''; 

// Cari berdasarkan id_category
$stmtCat = $conn->prepare("SELECT * FROM categories WHERE id_category = ?");
$stmtCat->bind_param("i", $id_cat); 
$stmtCat->execute();
$cat = $stmtCat->get_result()->fetch_assoc();

// Jika kategori tidak ditemukan
if (!$cat) {
    echo "<div style='text-align:center; margin-top:50px; font-family:Poppins;'>";
    echo "<h2>Kategori Tidak Ditemukan</h2>";
    echo "<p>ID Kategori yang dicari: " . htmlspecialchars($id_cat) . "</p>";
    echo "<a href='../index.php'>Kembali ke Beranda</a>";
    echo "</div>";
    exit;
}

// Query untuk mengambil resep (Sesuaikan nama kolom category_id menjadi id_category)
$stmt = $conn->prepare("SELECT * FROM recipes WHERE id_category = ? AND deleted_at IS NULL");
$stmt->bind_param("i", $id_cat);
$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title><?= $cat['name'] ?> | YummyCraft</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>

<nav class="nav">
    <a href="../index.php" class="logo">🍲 YummyCraft</a>
</nav>

<main class="container" style="max-width: 1100px; margin: 40px auto; padding: 0 20px;">
    <div style="text-align: center; margin-bottom: 40px;">
        <h1 style="font-family: 'Poppins'; color: #333; margin-bottom: 10px;">
            Kategori: <?= htmlspecialchars($cat['category_name']) ?>
        </h1>
        <p style="color: #888;"><?= htmlspecialchars($cat['description'] ?? 'Jelajahi berbagai resep lezat dalam kategori ini.') ?></p>
        <div style="width: 50px; height: 3px; background: #ff9800; margin: 15px auto;"></div>
    </div>

    <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(280px, 1fr)); gap: 25px;">
        <?php while($r = $result->fetch_assoc()): 
            $img_src = (!empty($r['image']) && file_exists("../uploads/recipes/" . $r['image'])) 
                       ? "../uploads/recipes/" . $r['image'] 
                       : "../assets/img/default-recipe.jpg";
        ?>
            <div class="card" style="background: white; border-radius: 15px; overflow: hidden; box-shadow: 0 10px 20px rgba(0,0,0,0.05); transition: 0.3s;">
                <a href="detail.php?id=<?= $r['id_recipe'] ?>" style="text-decoration: none; color: inherit;">
                    <img src="<?= $img_src ?>" style="width: 100%; height: 200px; object-fit: cover;">
                    <div style="padding: 20px;">
                        <h3 style="font-size: 18px; margin-bottom: 10px; font-family: 'Poppins';"><?= htmlspecialchars($r['title']) ?></h3>
                        <p style="font-size: 13px; color: #777; line-height: 1.6;">
                            <?= substr(strip_tags($r['description']), 0, 80) ?>...
                        </p>
                    </div>
                </a>
            </div>
        <?php endwhile; ?>
    </div>
</main>

</body>
</html>
