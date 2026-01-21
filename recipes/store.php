<?php
session_start();
include "../config/database.php";
include "../auth/auth_check.php";

// 1. Ambil data form
$title        = $_POST['title'];
$description  = $_POST['description'];
$instructions = $_POST['instructions'];
$id_category  = $_POST['id_category'];
$id_user      = $_SESSION['user_id'];

// 2. ====== TARUH KODE UPLOAD DI SINI ======
$filename = null;

if (!empty($_FILES['image']['name'])) {
    $ext = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));

    // validasi ekstensi
    $allowed = ['jpg','jpeg','png','webp'];
    if (in_array($ext, $allowed)) {
        $filename = time() . "-" . uniqid() . "." . $ext;
        move_uploaded_file(
            $_FILES['image']['tmp_name'],
            "../uploads/recipes/" . $filename
        );
    }
}
// 3. =======================================

// 4. Simpan ke database
$query = "INSERT INTO recipes 
(title, description, instructions, image, id_category, id_user)
VALUES (?, ?, ?, ?, ?, ?)";

$stmt = mysqli_prepare($conn, $query);
mysqli_stmt_bind_param(
    $stmt,
    "ssssii",
    $title,
    $description,
    $instructions,
    $filename,
    $id_category,
    $id_user
);

mysqli_stmt_execute($stmt);

// 5. Redirect
header("Location: index.php");
exit;
