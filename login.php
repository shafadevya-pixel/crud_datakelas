<?php
session_start();
require_once "config/koneksi.php";

if (isset($_SESSION['admin'])) {
    header("Location: index.php");
    exit;
}

$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = trim($_POST['username'] ?? "");
    $password = $_POST['password'] ?? "";

    if ($username == "" || $password == "") {
        $error = "Username dan password wajib diisi!";
    } else {
        $stmt = mysqli_prepare(
            $conn,
            "SELECT * FROM admin WHERE username = ?"
        );

        mysqli_stmt_bind_param($stmt, "s", $username);
        mysqli_stmt_execute($stmt);

        $result = mysqli_stmt_get_result($stmt);
        $admin = mysqli_fetch_assoc($result);

        if ($admin && password_verify($password, $admin['password'])) {
            session_regenerate_id(true);
            $_SESSION['admin'] = $admin['username'];

            header("Location: index.php");
            exit;
        } else {
            $error = "Username atau password salah!";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin | Sistem Data Kelas</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body class="login-body">

<div class="login-container">

    <div class="login-left">
        <div class="book-icon">▤</div>

        <h1>Sistem Data Kelas</h1>

        <p>
            Kelola informasi kelas dengan mudah
            dan cepat.
        </p>

        <div class="school-illustration">
            🎓
            <span>📚</span>
        </div>
    </div>

    <div class="login-right">
        <h2>Login Admin</h2>
        <p class="login-subtitle">
            Silakan masuk untuk melanjutkan
        </p>

        <?php if ($error): ?>
            <div class="alert error">
                <?= htmlspecialchars($error) ?>
            </div>
        <?php endif; ?>

        <form method="POST">
            <div class="input-group">
                <label>Username</label>
                <input
                    type="text"
                    name="username"
                    placeholder="Masukkan username"
                    required
                >
            </div>

            <div class="input-group">
                <label>Password</label>
                <input
                    type="password"
                    name="password"
                    placeholder="Masukkan password"
                    required
                >
            </div>

            <button type="submit" class="login-button">
                ⇥ Login
            </button>
        </form>
    </div>

</div>

</body>
</html>