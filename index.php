<?php session_start(); ?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>YummyCraft - Berbagi Resep Lezat</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body class="index-page">

<nav>
    <div class="logo">
        <img src="assets/img/logo.png" alt="YummyCraft">
        <span>YummyCraft</span>
    </div>

    <div class="nav-action">
        <?php if (isset($_SESSION['user_id'])): ?>
            <a href="recipes/create.php" class="btn btn-primary">Tulis Resep</a>
            <a href="dashboard.php" class="btn btn-outline">Dashboard</a>
            <a href="auth/logout.php" class="btn">Logout</a>
        <?php else: ?>
            <a href="auth/login.php" class="btn btn-outline">Masuk</a>
            <a href="auth/register.php" class="btn btn-primary">Daftar</a>
        <?php endif; ?>
    </div>
</nav>

<main class="container">

    <section class="hero-section">
        <h1>Temukan Resep </h1>
        <div class="search-wrapper">
            <input type="text" id="search" placeholder="Cari resep masakan...">
        </div>
    </section>

    <?php
    include "config/koneksi.php";
    $kategori = mysqli_query($conn, "SELECT * FROM categories");
    ?>
    
    <section id="search-results-section" class="section" style="display: none;">
    <h3 class="section-title">Hasil Pencarian</h3>
    <div id="search-results-list" class="grid-auto">
        </div>
    <hr style="margin-top: 40px; border: 0; border-top: 1px solid #eee;">
    </section>

    <section class="section">
        <h3 class="section-title">Telusuri Kategori</h3>
        <div class="grid-auto">
    <?php while ($row = mysqli_fetch_assoc($kategori)) { 
        $img_kat = !empty($row['image']) ? "uploads/categories/".$row['image'] : "assets/img/default-cat.jpg";
        ?>
        <a href="recipes/index.php?id=<?= $row['id_category']; ?>" class="card category-card">
            <img src="<?= $img_kat; ?>" alt="<?= htmlspecialchars($row['category_name']); ?>">
            <span><?= htmlspecialchars($row['category_name']); ?></span>
        </a>
        <?php } ?>
    </div>
    </section>

    <section class="section">
    <h3 class="section-title">Resep Terbaru</h3>
    <div id="recipe-list" class="grid-auto">
        <?php
        $query_resep = mysqli_query($conn, "SELECT r.*, u.name as pembuat FROM recipes r JOIN users u ON r.id_user = u.id_user WHERE r.status = 'published' ORDER BY r.id_recipe DESC LIMIT 6");
        while($r = mysqli_fetch_assoc($query_resep)):
            // Cek jika gambar ada, jika tidak pakai default
            $gambar_resep = (!empty($r['image']) && file_exists("uploads/recipes/" . $r['image'])) ? "uploads/recipes/" . $r['image'] : "assets/img/default-recipe.jpg";
        ?>
            <div class="card recipe-card">
                <a href="recipes/detail.php?id=<?= $r['id_recipe']; ?>">
                    <img src="<?= $gambar_resep; ?>" alt="<?= htmlspecialchars($r['title']); ?>" style="width: 100%; height: 200px; object-fit: cover;">
                    <div class="recipe-card-body" style="padding: 15px;">
                        <h4 style="font-size: 16px; font-weight: 600; margin-bottom: 5px; color: #333;">
                            <?= htmlspecialchars($r['title']); ?>
                        </h4>
                        <p style="font-size: 12px; color: #888;">
                            <i class="fas fa-user"></i> Oleh: <?= htmlspecialchars($r['pembuat']); ?>
                        </p>
                    </div>
                </a>
            </div>
        <?php endwhile; ?>
    </div>

    <div class="center" style="margin-top: 30px; text-align: center;">
    <button id="load-more-btn" data-page="1" class="btn btn-primary" style="background: #ff9800; border:none; padding: 12px 30px; border-radius: 10px; cursor:pointer;">
        Lihat Lebih Banyak
    </button>
</div>
</section>

</main>
<?php include "footer.php"; ?>
<script>
const recipeList = document.getElementById("recipe-list");
const searchInput = document.getElementById("search");
const searchResultsSection = document.getElementById("search-results-section");
const searchResultsList = document.getElementById("search-results-list");

// 1. Load data awal (Resep Terbaru)
loadAll();

function loadAll() {
    fetch("recipes/load_all.php")
        .then(res => res.json())
        .then(data => renderDefault(data))
        .catch(err => console.log("Gagal load data"));
}

// 2. Fungsi Render untuk "Resep Terbaru"
function renderDefault(data) {
    if(data.length === 0) {
        recipeList.innerHTML = "<p>Belum ada resep.</p>";
        return;
    }
    let html = "";
    data.forEach(r => {
        let img = r.image ? `uploads/recipes/${r.image}` : "assets/img/default-recipe.jpg";
        html += `
            <div class="card recipe-card">
                <img src="${img}" alt="${r.title}" style="width: 100%; height: 200px; object-fit: cover;">
                <div class="recipe-card-body" style="padding:15px;">
                    <h4><a href="recipes/detail.php?id=${r.id_recipe}">${r.title}</a></h4>
                </div>
            </div>`;
    });
    recipeList.innerHTML = html;
}

// 3. Logika Pencarian (Hasil muncul di ATAS)
searchInput.addEventListener("keyup", function () {
    let keyword = this.value;

    if (keyword.length > 2) {
        fetch("recipes/search.php?q=" + keyword)
            .then(res => res.json())
            .then(data => {
                searchResultsSection.style.display = "block";
                searchResultsList.innerHTML = ""; // Bersihkan hasil sebelumnya

                if(data.length === 0) {
                    searchResultsList.innerHTML = "<p style='grid-column: 1/-1; text-align:center;'>Resep tidak ditemukan.</p>";
                } else {
                    data.forEach(r => {
                        let img = r.image ? `uploads/recipes/${r.image}` : "assets/img/default-recipe.jpg";
                        let html = `
                            <div class="card recipe-card">
                                <img src="${img}" alt="${r.title}" style="width: 100%; height: 200px; object-fit: cover;">
                                <div class="recipe-card-body" style="padding:15px;">
                                    <h4><a href="recipes/detail.php?id=${r.id_recipe}">${r.title}</a></h4>
                                </div>
                            </div>`;
                        searchResultsList.insertAdjacentHTML('beforeend', html);
                    });
                }
            });
    } else {
        searchResultsSection.style.display = "none";
    }
});

// 4. Logika Tombol Lihat Lebih Banyak (Load More)
document.getElementById('load-more-btn').addEventListener('click', function() {
    let btn = this;
    let currentPage = parseInt(btn.getAttribute('data-page')) + 1;
    
    btn.innerText = "Memuat...";
    btn.disabled = true;

    fetch('fetch_more.php?page=' + currentPage)
    .then(response => response.text())
    .then(data => {
        if (data.trim() === "empty") {
            btn.innerText = "Semua resep sudah ditampilkan";
            btn.style.background = "#ccc";
            btn.disabled = true;
        } else {
            recipeList.insertAdjacentHTML('beforeend', data);
            btn.setAttribute('data-page', currentPage);
            btn.innerText = "Lihat Lebih Banyak";
            btn.disabled = false;
        }
    })
    .catch(error => {
        console.error('Error:', error);
        btn.innerText = "Lihat Lebih Banyak";
        btn.disabled = false;
    });
});
</script>

</body>
</html>