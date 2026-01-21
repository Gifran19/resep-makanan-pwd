<?php
include "config/koneksi.php";

// Tentukan berapa banyak resep yang ingin dimuat setiap kali klik
$limit = 6;
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$offset = ($page - 1) * $limit;

// Ambil resep tambahan (mulai dari data setelah resep yang sudah tampil)
$query = mysqli_query($conn, "SELECT r.*, u.name as pembuat FROM recipes r 
                              JOIN users u ON r.id_user = u.id_user 
                              WHERE r.status = 'published' 
                              ORDER BY r.id_recipe DESC 
                              LIMIT $offset, $limit");

if (mysqli_num_rows($query) > 0) {
    while($r = mysqli_fetch_assoc($query)):
        $gambar = (!empty($r['image'])) ? "uploads/recipes/".$r['image'] : "assets/img/default-recipe.jpg";
        ?>
        <div class="card recipe-card">
            <a href="recipes/detail.php?id=<?= $r['id_recipe']; ?>" style="text-decoration:none; color:inherit;">
                <img src="<?= $gambar; ?>" style="width: 100%; height: 200px; object-fit: cover; border-radius: 15px 15px 0 0;">
                <div style="padding: 15px;">
                    <h4 style="margin:0; font-size:16px;"><?= htmlspecialchars($r['title']); ?></h4>
                    <p style="font-size: 12px; color: #888; margin-top:5px;">Oleh: <?= htmlspecialchars($r['pembuat']); ?></p>
                </div>
            </a>
        </div>
        <?php
    endwhile;
} else {
    echo "empty"; // Kirim tanda jika sudah tidak ada resep lagi
}
?>