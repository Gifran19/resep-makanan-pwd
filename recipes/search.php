<?php
include "../config/database.php";
$q = "%".$_GET['q']."%";

// Tambahkan 'image' setelah 'title'
$stmt = $conn->prepare(
"SELECT id_recipe, title, image FROM recipes 
 WHERE title LIKE ? AND deleted_at IS NULL AND status = 'published'"
);
$stmt->bind_param("s", $q);
$stmt->execute();

$res = $stmt->get_result();
echo json_encode($res->fetch_all(MYSQLI_ASSOC));