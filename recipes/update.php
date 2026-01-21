<?php
include "../config/database.php";
session_start();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id_recipe = $_POST['id'];
    $title = $_POST['title'];
    $id_category = $_POST['id_category']; // Ambil ID kategori dari form
    $description = $_POST['description']; // Bahan-bahan
    $instructions = $_POST['instructions'];

    // Update Query
    $query = "UPDATE recipes SET 
                title = '$title', 
                id_category = '$id_category', 
                description = '$description', 
                instructions = '$instructions' 
              WHERE id_recipe = '$id_recipe' AND id_user = '".$_SESSION['user_id']."'";

    if (mysqli_query($conn, $query)) {
        // REDIRECT YANG BENAR: Kembali ke dashboard
        echo "<script>alert('Resep berhasil diperbarui!'); window.location='../dashboard.php';</script>";
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>