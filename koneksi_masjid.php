<?php
// Kredensial database dibaca dari environment variable, BUKAN hardcode di sini,
// supaya file ini aman untuk repo public.
// - Docker: di-set lewat docker-compose.yml
// - InfinityFree/lokal tanpa Docker: taruh di file .env (lihat .env.example), tidak ikut ke git
$envFile = __DIR__ . '/.env';
if (file_exists($envFile)) {
    foreach (parse_ini_file($envFile) as $key => $value) {
        if (getenv($key) === false) putenv("$key=$value");
    }
}

$servername = getenv('DB_HOST') ?: "localhost";
$username = getenv('DB_USER') ?: "root";
$password = getenv('DB_PASS') ?: "";
$dbname = getenv('DB_NAME') ?: "tpwj";

// Membuat koneksi
$conn = new mysqli($servername, $username, $password, $dbname);

// Mengecek koneksi
if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}
$conn->set_charset("utf8mb4");
//echo "Koneksi berhasil";//
?>
