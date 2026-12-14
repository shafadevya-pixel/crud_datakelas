
<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

$host = "localhost";
$user = "root";
$pass = "";
$db   = "db_manajemen_kelas";

try {
    // Koneksi ke MySQL
    $conn = new mysqli($host, $user, $pass);

    $conn->set_charset("utf8mb4");

    // Membuat database jika belum ada
    $conn->query("CREATE DATABASE IF NOT EXISTS `$db`");

    // Memilih database
    $conn->select_db($db);

    // Membuat tabel admin
    $conn->query("
        CREATE TABLE IF NOT EXISTS admin (
            id INT AUTO_INCREMENT PRIMARY KEY,
            username VARCHAR(50) NOT NULL UNIQUE,
            password VARCHAR(255) NOT NULL
        )
    ");

    // Membuat tabel kelas
    $conn->query("
        CREATE TABLE IF NOT EXISTS kelas (
            id INT AUTO_INCREMENT PRIMARY KEY,
            kode_kelas VARCHAR(20) NOT NULL UNIQUE,
            nama_kelas VARCHAR(100) NOT NULL
        )
    ");

    // Membuat akun admin
    $username = "admin";
    $password = password_hash("admin123", PASSWORD_DEFAULT);

    $stmt = $conn->prepare("
        INSERT INTO admin (username, password)
        VALUES (?, ?)
        ON DUPLICATE KEY UPDATE password = VALUES(password)
    ");

    $stmt->bind_param("ss", $username, $password);
    $stmt->execute();

    echo "
    <!DOCTYPE html>
    <html lang='id'>
    <head>
        <meta charset='UTF-8'>
        <title>Setup Berhasil</title>
        <style>
            body {
                font-family: Arial;
                background: #eef3fc;
                display: grid;
                place-items: center;
                min-height: 100vh;
            }
            .card {
                background: white;
                padding: 35px;
                border-radius: 15px;
                text-align: center;
                box-shadow: 0 5px 20px #ccd5e5;
            }
            h2 { color: #17366f; }
            a {
                display: inline-block;
                background: #17366f;
                color: white;
                padding: 12px 22px;
                border-radius: 8px;
                text-decoration: none;
                margin-top: 15px;
            }
        </style>
    </head>
    <body>
        <div class='card'>
            <h2>Setup Berhasil!</h2>
            <p>Database dan akun admin berhasil dibuat.</p>
            <p>Username: <b>admin</b></p>
            <p>Password: <b>admin123</b></p>
            <a href='login.php'>Buka Halaman Login</a>
        </div>
    </body>
    </html>
    ";

} catch (mysqli_sql_exception $e) {
    die("Terjadi kesalahan: " . htmlspecialchars($e->getMessage()));
}
?>
