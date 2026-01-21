<?php
session_start();
include "../config/koneksi.php";

if (!isset($_SESSION['user_id'])) {
    echo "login_required";
    exit;
}

$user_id = $_SESSION['user_id'];
$recipe_id = $_GET['id'];

// Cek apakah sudah ada di favorit
$check = mysqli_query($conn, "SELECT * FROM favorites WHERE id_user = '$user_id' AND id_recipe = '$recipe_id'");

if (mysqli_num_rows($check) > 0) {
    mysqli_query($conn, "DELETE FROM favorites WHERE id_user = '$user_id' AND id_recipe = '$recipe_id'");
    echo "removed";
} else {
    mysqli_query($conn, "INSERT INTO favorites (id_user, id_recipe) VALUES ('$user_id', '$recipe_id')");
    echo "added";
}