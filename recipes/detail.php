<?php
session_start();
include "../config/koneksi.php";

// Ambil ID dari URL
$id = mysqli_real_escape_string($conn, $_GET['id']);

// Ambil detail resep dan nama pembuatnya
$query = mysqli_query($conn, "SELECT r.*, u.name as pembuat, c.category_name 
                              FROM recipes r 
                              JOIN users u ON r.id_user = u.id_user 
                              JOIN categories c ON r.id_category = c.id_category
                              WHERE r.id_recipe = '$id'");
$data = mysqli_fetch_assoc($query);

// Jika resep tidak ditemukan
if (!$data) {
    echo "<script>alert('Resep tidak ditemukan!'); window.location='../index.php';</script>";
    exit;
}


$ingredients = explode("\n", $data['ingredients']);
$steps = explode("\n", $data['instructions']);

?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title><?= $data['title']; ?> - YummyCraft</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body style="background: #fff;">

<nav style="box-shadow: 0 2px 10px rgba(0,0,0,0.05);">
    <div class="logo">
        <a href="../index.php" style="display:flex; align-items:center; gap:10px;">
            <img src="../assets/img/logo.png" alt="Logo" style="height:32px;">
            <span style="color:var(--primary); font-weight:800;">YummyCraft</span>
        </a>
    </div>
    <div class="nav-action">
        <a href="../index.php" class="btn btn-outline">Kembali</a>
    </div>
</nav>

<main class="container" style="max-width: 800px; margin-top: 40px; padding-bottom: 100px;">
    
    <div style="text-align: center; margin-bottom: 40px;">
        <span style="background: #fff3e0; color: #ff9800; padding: 5px 15px; border-radius: 20px; font-size: 14px; font-weight: 600;">
            <?= $data['category_name']; ?>
        </span>
        <h1 style="font-size: 36px; font-weight: 700; margin: 15px 0; color: #333;"><?= $data['title']; ?></h1>
        <p style="color: #888;">
            <i class="fas fa-user-circle"></i> Ditulis oleh <strong style="color: #333;"><?= $data['pembuat']; ?></strong>
        </p>
    </div>

    <div style="width: 100%; height: 450px; border-radius: 20px; overflow: hidden; margin-bottom: 40px; box-shadow: 0 15px 35px rgba(0,0,0,0.1);">
        <img src="../uploads/recipes/<?= $data['image']; ?>" style="width: 100%; height: 100%; object-fit: cover;">
    </div>

    <div style="background: #fafafa; padding: 30px; border-radius: 15px; margin-bottom: 40px; line-height: 1.8; color: #555; border-left: 5px solid var(--primary);">
        <?= nl2br($data['description']); ?>
    </div>

    <div style="display: flex; gap: 50px; flex-wrap: wrap;">
        <div style="flex: 1; min-width: 300px;">
            <h3 style="font-size: 24px; margin-bottom: 20px; color: #333; border-bottom: 2px solid #eee; padding-bottom: 10px;">Bahan-bahan :</h3>
            <ul style="list-style: none; padding: 0;">
                <?php foreach($ingredients as $ing): if(trim($ing) == "") continue; ?>
                    <li style="padding: 12px 0; border-bottom: 1px solid #f0f0f0; display: flex; align-items: center; gap: 10px;">
                        <i class="fas fa-check-circle" style="color: #4caf50;"></i>
                        <span><?= htmlspecialchars($ing); ?></span>
                    </li>
                <?php endforeach; ?>
            </ul>
        </div>

        <div style="flex: 1.5; min-width: 300px;">
            <h3 style="font-size: 24px; margin-bottom: 20px; color: #333; border-bottom: 2px solid #eee; padding-bottom: 10px;">Cara Membuat :</h3>
            <?php $no = 1; foreach($steps as $step): if(trim($step) == "") continue; ?>
                <div style="display: flex; gap: 20px; margin-bottom: 25px;">
                    <div style="min-width: 35px; height: 35px; background: #333; color: #fff; border-radius: 8px; display: flex; align-items: center; justify-content: center; font-weight: 700;">
                        <?= $no++; ?>
                    </div>
                    <div style="line-height: 1.7; color: #444; padding-top: 5px;">
                        <?= htmlspecialchars($step); ?>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>

    <div style="margin-top: 60px; padding-top: 30px; border-top: 1px solid #eee; display: flex; gap: 20px;">
        <button id="btnFav" onclick="toggleFavorite(<?= $data['id_recipe']; ?>)" class="btn" style="background: #fff0f0; color: #ff4d4d; cursor: pointer; ...">
            <i class="fas fa-heart"></i> Simpan ke Favorit
        </button>
        <button class="btn" onclick="shareRecipe()" style="background: #f0f4ff; color: #2196f3; cursor: pointer; ...">
            <i class="fas fa-share-alt"></i> Bagikan Resep
        </button>
    </div>

</main>
<script>
function shareRecipe() {
    if (navigator.share) {
        navigator.share({
            title: '<?= $data["title"]; ?>',
            text: 'Cek resep lezat ini di YummyCraft!',
            url: window.location.href
        }).catch(console.error);
    } else {
        // Jika browser tidak mendukung, otomatis copy link
        navigator.clipboard.writeText(window.location.href);
        alert("Link resep berhasil disalin ke clipboard!");
    }
}

    function toggleFavorite(recipeId) {
    fetch('toggle_favorite.php?id=' + recipeId)
    .then(response => response.text())
    .then(data => {
        if(data === 'login_required') {
            alert('Silakan login terlebih dahulu untuk menyimpan favorit!');
        } else if(data === 'added') {
            alert('Berhasil ditambah ke favorit!');
            document.getElementById('btnFav').style.background = '#ff4d4d';
            document.getElementById('btnFav').style.color = '#fff';
        } else {
            alert('Dihapus dari favorit.');
            document.getElementById('btnFav').style.background = '#fff0f0';
            document.getElementById('btnFav').style.color = '#ff4d4d';
        }
    });
}
</script>

<?php include "../footer.php"; ?>

</body>
</html>