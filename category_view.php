<?php 
session_start();
include "config/koneksi.php";

// Ambil ID kategori dari URL
$id_cat = isset($_GET['id']) ? mysqli_real_escape_string($conn, $_GET['id']) : 0;

// Ambil Nama Kategori untuk Judul
$cat_query = mysqli_query($conn, "SELECT category_name FROM categories WHERE id_category = '$id_cat'");
$cat_data  = mysqli_fetch_assoc($cat_query);

// Ambil Resep berdasarkan Kategori
$resep_query = mysqli_query($conn, "SELECT * FROM recipes WHERE id_category = '$id_cat' ORDER BY id_recipe DESC");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Kategori <?= $cat_data['category_name']; ?> - YummyCraft</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<nav>
    <div class="logo">
        <a href="index.php" style="display:flex; align-items:center; gap:10px;">
            <img src="assets/img/logo.png" alt="Logo" style="height:32px;">
            <span style="color:var(--primary); font-weight:800;">YummyCraft</span>
        </a>
    </div>
</nav>

<main class="container">
    <section class="section">
        <h2 class="section-title">Resep untuk: <?= htmlspecialchars($cat_data['category_name']); ?></h2>
        
        <div class="grid-auto">
            <?php if(mysqli_num_rows($resep_query) > 0): ?>
                <?php while($r = mysqli_fetch_assoc($resep_query)): 
                    $img = !empty($r['image']) ? "uploads/recipes/".$r['image'] : "assets/img/default-recipe.jpg";
                ?>
                    <div class="card recipe-card">
                        <img src="<?= $img; ?>" alt="<?= $r['title']; ?>">
                        <div class="recipe-card-body">
                            <h4><a href="recipes/detail.php?id=<?= $r['id_recipe']; ?>"><?= $r['title']; ?></a></h4>
                        </div>
                    </div>
                <?php endwhile; ?>
            <?php else: ?>
                <p style="grid-column: 1/-1; text-align: center; color: #777;">Belum ada resep di kategori ini.</p>
            <?php endif; ?>
        </div>
        
        <div class="center">
            <a href="index.php" class="btn btn-outline">Kembali ke Beranda</a>
        </div>
    </section>
</main>

<?php include "footer.php"; ?>

</body>
</html>