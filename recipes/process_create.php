<?php
session_start();
include "../config/koneksi.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id_user = $_SESSION['user_id'];
    
    // Menangkap data kategori dari form
    $id_category = mysqli_real_escape_string($conn, $_POST['id_category']); 
    
    $title = mysqli_real_escape_string($conn, $_POST['title']);
    $description = mysqli_real_escape_string($conn, $_POST['description']);
    
    // Menggabungkan array menjadi string dengan pemisah baris baru (\n)
    $ingredients = isset($_POST['ingredients']) ? implode("\n", $_POST['ingredients']) : ""; 
    $steps = isset($_POST['steps']) ? implode("\n", $_POST['steps']) : "";
    
    // Cek tombol mana yang diklik (publish atau draft)
    $status = (isset($_POST['action']) && $_POST['action'] == 'publish') ? 'published' : 'draft';

    // Proses Upload Gambar
    $filename = $_FILES['image']['name'];
    if ($filename != "") {
        $tmp_name = $_FILES['image']['tmp_name'];
        // Pastikan folder ../uploads/recipes/ sudah ada
        move_uploaded_file($tmp_name, "../uploads/recipes/" . $filename);
    } else {
        $filename = "default.jpg"; 
    }

    // UPDATE: Menambahkan id_category ke dalam Query INSERT
    
    $query = "INSERT INTO recipes (id_user, id_category, title, description, ingredients, instructions, image, status) 
          VALUES ('$id_user', '$id_category', '$title', '$description', '$ingredients', '$steps', '$filename', '$status')";
    
    if (mysqli_query($conn, $query)) {
        $msg = ($status == 'published') ? "Resep berhasil diterbitkan!" : "Resep disimpan sebagai draf.";
        echo "<script>alert('$msg'); window.location='../dashboard.php';</script>";
    } else {
        // Debugging jika query gagal
        echo "Error: " . mysqli_error($conn);
    }
}
?>