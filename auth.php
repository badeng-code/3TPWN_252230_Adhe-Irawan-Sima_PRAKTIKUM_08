
<?php
// auth.php - penjaga halaman dan pembaruan nama pengguna
session_start();

require_once __DIR__ . "/koneksi.php";

if (!isset($_SESSION["id"])) {
    header("Location: login.php");
    exit;
}

// Ambil data terbaru pengguna dari database
$stmt = mysqli_prepare(
    $koneksi,
    "SELECT nama FROM pengguna WHERE id = ?"
);

mysqli_stmt_bind_param($stmt, "i", $_SESSION["id"]);
mysqli_stmt_execute($stmt);

$akun = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

if ($akun === null) {
    $_SESSION = [];
    session_destroy();
    header("Location: login.php");
    exit;
}

// Perbarui nama pada session
$_SESSION["nama"] = $akun["nama"];

function butuhPeran(string $peran): void
{
    if (($_SESSION["peran"] ?? "") !== $peran) {
        http_response_code(403);
        exit("Halaman ini hanya untuk " . htmlspecialchars($peran) . ".");
    }
}
