<?php
session_start();
include "../config/database.php"; 

$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST['email'];
    $password = $_POST['password'];

    $q = $conn->prepare("SELECT * FROM users WHERE email=?");
    $q->bind_param("s", $email);
    $q->execute();
    $res = $q->get_result();

    if ($res->num_rows == 1) {
        $user = $res->fetch_assoc();
        if (password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['id_user'];
            $_SESSION['name']    = $user['name'];
            $_SESSION['role']    = $user['role']; 

            header("Location: ../dashboard.php"); 
            exit;
        }
    }
    $error = "Email atau password salah";
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - YummyCraft</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>

<div class="auth-wrapper"> <div class="auth-card">
        <h2>Masuk</h2>
        <p>Selamat datang di YummyCraft</p>

        <?php if ($error): ?>
            <div style="background: #ffebee; color: #c62828; padding: 10px; border-radius: 8px; margin-bottom: 15px; font-size: 14px; text-align: center;">
                <?= $error ?>
            </div>
        <?php endif; ?>

        <form method="POST">
            <div class="form-group"> <label>Email</label>
                <input type="email" name="email" placeholder="Masukkan email Anda" required>
            </div>

            <div class="form-group"> <label>Password</label>
                <input type="password" name="password" placeholder="Masukkan password Anda" required>
            </div>

            <button type="submit" class="btn btn-primary" style="width: 100%; border-radius: 8px; margin-top: 10px;">Masuk</button>
        </form>

        <div class="auth-footer">
            Belum punya akun? <a href="register.php">Daftar Sekarang</a>
        </div>
    </div>
</div>
</body>
</html>