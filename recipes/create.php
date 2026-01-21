<?php 
session_start();
include "../config/koneksi.php";
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tulis Resep - YummyCraft</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body style="background: #fff;">

<nav style="box-shadow: none; border-bottom: 1px solid #eee;">
    <div class="logo">
        <img src="../assets/img/logo.png" alt="Logo" style="height:40px;">
        <span style="color:#5D4037; font-weight:700;">YummyCraft</span>
    </div>
    <div class="nav-action">
    <a href="../dashboard.php" class="btn btn-outline" style="border:1px solid #ddd; color:#ff4d4d; text-decoration:none;">Hapus</a>
    <button type="submit" name="action" value="draft" form="recipeForm" class="btn" style="background:#eee; color:#333;">Simpan dan tutup</button>
    <button type="submit" name="action" value="publish" form="recipeForm" class="btn btn-primary" style="background:#ff9800;">Terbitkan</button>
</div>
</nav>

<main class="container" style="max-width: 900px; margin-top: 30px;">
    <form id="recipeForm" action="process_create.php" method="POST" enctype="multipart/form-data">
        
        <div id="imageContainer" style="width: 300px; height: 350px; border: 2px dashed #ccc; border-radius: 15px; display: flex; flex-direction: column; align-items: center; justify-content: center; background: #fafafa; cursor: pointer; position: relative; overflow: hidden;">
            <img id="imagePreview" src="#" alt="Preview" style="display: none; width: 100%; height: 100%; object-fit: cover; position: absolute; top: 0; left: 0;">
            <div id="placeholderText" style="text-align: center;">
            <i class="fas fa-camera" style="font-size: 40px; color: #bbb;"></i>
            <p style="color: #999; margin-top: 10px;">Foto Masakan</p>
    </div>

    <input type="file" name="image" accept="image/*" onchange="previewImage(this)" required style="opacity: 0; position: absolute; width: 100%; height: 100%; cursor: pointer; z-index: 10;">
</div>


            <div style="flex: 1;">
                <input type="text" name="title" placeholder="[Wajib] Judul : Ayam Pop" style="width: 100%; font-size: 32px; font-weight: 700; border: none; background: #E1E5EB; padding: 15px; border-radius: 10px; margin-bottom: 20px; outline: none;">
                
                <div style="display: flex; align-items: center; gap: 10px; margin-bottom: 20px;">
                    <div style="width: 35px; height: 35px; background: #eee; border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                        <i class="fas fa-user" style="color: #aaa;"></i>
                    </div>
                    <span style="font-weight: 600;"><?= $_SESSION['name']; ?></span>
                </div>

                <textarea name="description" placeholder="[Opsional] Cerita dibalik masakan ini atau deskripsi masakan" style="width: 100%; height: 150px; border: none; background: #E1E5EB; padding: 15px; border-radius: 10px; resize: none; outline: none;"></textarea>
            </div>
        </div>

        <div style="margin-top: 20px;">
    <label style="display: block; font-weight: 600; margin-bottom: 10px; color: #5D4037;">Pilih Kategori :</label>
    <select name="id_category" required style="width: 100%; padding: 12px; border: none; background: #E1E5EB; border-radius: 10px; outline: none; appearance: none; cursor: pointer;">
        <option value="">-- Pilih Kategori Masakan --</option>
        <?php 
        // Ambil data kategori dari database
        $kategori_db = mysqli_query($conn, "SELECT * FROM categories ORDER BY category_name ASC");
        while($k = mysqli_fetch_assoc($kategori_db)) {
            echo "<option value='".$k['id_category']."'>".$k['category_name']."</option>";
        }
        ?>
    </select>
</div>

        <div style="display: flex; gap: 50px;">
            <div style="flex: 1;">
                <h2 style="font-size: 24px; margin-bottom: 20px;">Bahan :</h2>
                <div id="ingredient-list">
                    <div style="display: flex; align-items: center; gap: 10px; margin-bottom: 10px;">
                        <input type="text" name="ingredients[]" placeholder="Misal: 1 ekor ayam" style="flex: 1; padding: 12px; border: none; background: #E1E5EB; border-radius: 8px;">
                        <i class="fas fa-ellipsis-h" style="color: #ccc;"></i>
                    </div>
                </div>
                <button type="button" onclick="addIngredient()" style="width: 100%; padding: 12px; border: 2px solid #eee; background: white; border-radius: 10px; cursor: pointer; margin-top: 10px; font-weight: 600;">
                    <i class="fas fa-plus"></i> Bahan
                </button>
            </div>

            <div style="flex: 1.5;">
                <h2 style="font-size: 24px; margin-bottom: 20px;">Cara Membuat :</h2>
                <div id="step-list">
                    <div style="display: flex; gap: 15px; margin-bottom: 20px;">
                        <div style="background: black; color: white; width: 30px; height: 30px; border-radius: 5px; display: flex; align-items: center; justify-content: center; font-weight: bold;">1</div>
                        <div style="flex: 1;">
                            <textarea name="steps[]" placeholder="Misal: Potong ayam menjadi beberapa bagian" style="width: 100%; padding: 12px; border: none; background: #E1E5EB; border-radius: 8px; resize: none;"></textarea>
                        </div>
                    </div>
                </div>
                <button type="button" onclick="addStep()" style="float: right; padding: 12px 25px; border: 2px solid #eee; background: white; border-radius: 10px; cursor: pointer; font-weight: 600;">
                    <i class="fas fa-plus"></i> Langkah
                </button>
            </div>
        </div>
    </form>
</main>

<script>
function previewImage(input) {
    const preview = document.getElementById('imagePreview');
    const placeholder = document.getElementById('placeholderText');
    const container = document.getElementById('imageContainer');

    if (input.files && input.files[0]) {
        const reader = new FileReader();

        reader.onload = function(e) {
            // Tampilkan gambar
            preview.src = e.target.result;
            preview.style.display = 'block';
            
            // Sembunyikan icon kamera dan teks
            placeholder.style.display = 'none';
            
            // Hilangkan border putus-putus
            container.style.border = 'none';
        }

        reader.readAsDataURL(input.files[0]);
    }
}    

// Fungsi tambah input bahan
function addIngredient() {
    const div = document.createElement('div');
    div.style.display = 'flex';
    div.style.cssText = 'display: flex; align-items: center; gap: 10px; margin-bottom: 10px;';
    div.innerHTML = `
        <input type="text" name="ingredients[]" placeholder="Tambahkan bahan..." style="flex: 1; padding: 12px; border: none; background: #E1E5EB; border-radius: 8px;">
        <i class="fas fa-ellipsis-h" style="color: #ccc;"></i>
    `;
    document.getElementById('ingredient-list').appendChild(div);
}

// Fungsi tambah input langkah
function addStep() {
    const list = document.getElementById('step-list');
    const stepCount = list.children.length + 1;
    const div = document.createElement('div');
    div.style.cssText = 'display: flex; gap: 15px; margin-bottom: 20px;';
    div.innerHTML = `
        <div style="background: black; color: white; width: 30px; height: 30px; border-radius: 5px; display: flex; align-items: center; justify-content: center; font-weight: bold;">${stepCount}</div>
        <div style="flex: 1;">
            <textarea name="steps[]" placeholder="Langkah selanjutnya..." style="width: 100%; padding: 12px; border: none; background: #E1E5EB; border-radius: 8px; resize: none;"></textarea>
        </div>
    `;
    list.appendChild(div);
}
</script>

</body>
</html>