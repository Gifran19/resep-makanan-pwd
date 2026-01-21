<?php
include "../config/database.php";
session_start();

$id = $_GET['id'];
$user_id = $_SESSION['user_id'];

// Pastikan hanya pemilik yang bisa menghapus
$query = "DELETE FROM recipes WHERE id_recipe = '$id' AND id_user = '$user_id'";

if (mysqli_query($conn, $query)) {
    // JANGAN arahkan ke recipes/index.php tanpa ID kategori
    // Lebih baik kembali ke Dashboard
    header("Location: ../dashboard.php?msg=deleted");
} else {
    echo "Gagal menghapus resep.";
}
?>