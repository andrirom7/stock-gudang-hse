
<?php
session_start();

if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit;
}

require_once "koneksi.php";

$total_barang = 0;
$total_stok = 0;
$stok_menipis = 0;

$result = $conn->query("SELECT COUNT(*) AS total FROM barang");
if ($result) {
    $total_barang = $result->fetch_assoc()["total"];
}

$result = $conn->query("SELECT COALESCE(SUM(stok), 0) AS total FROM barang");
if ($result) {
    $total_stok = $result->fetch_assoc()["total"];
}

$result = $conn->query(
    "SELECT COUNT(*) AS total FROM barang WHERE stok <= stok_minimum"
);
if ($result) {
    $stok_menipis = $result->fetch_assoc()["total"];
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Dashboard - STOCK GUDANG HSE</title>

<style>
* {
    box-sizing: border-box;
}

body {
    margin: 0;
    font-family: Arial, sans-serif;
    background: #f3f4f6;
    color: #333;
}

header {
    background: #c40000;
    color: white;
    padding: 20px;
}

header h2 {
    margin: 0 0 5px;
}

header p {
    margin: 0;
    font-size: 13px;
}

.container {
    padding: 18px;
    max-width: 1000px;
    margin: auto;
}

.welcome {
    margin-bottom: 20px;
}

.cards {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(140px, 1fr));
    gap: 12px;
}

.card {
    background: white;
    padding: 20px;
    border-radius: 10px;
    box-shadow: 0 2px 8px rgba(0,0,0,0.06);
}

.card h3 {
    font-size: 13px;
    color: #666;
    margin: 0 0 12px;
}

.card strong {
    font-size: 25px;
    color: #c40000;
}

.menu {
    margin-top: 25px;
}

.menu h3 {
    margin-bottom: 12px;
}

.menu a {
    display: block;
    background: white;
    color: #333;
    text-decoration: none;
    padding: 15px;
    margin-bottom: 10px;
    border-radius: 8px;
    border-left: 4px solid #c40000;
    font-weight: bold;
}

.menu a:hover {
    background: #fff0f0;
}

.logout {
    color: #c40000 !important;
    border-left-color: #777 !important;
}
</style>
</head>

<body>

<header>
    <h2>STOCK GUDANG HSE</h2>
    <p>PT MAYORA INDAH JAYANTI 1</p>
</header>

<div class="container">

    <div class="welcome">
        <h3>Selamat Datang, <?= htmlspecialchars($_SESSION["nama"]) ?></h3>
        <p>Dashboard Persediaan Gudang HSE</p>
    </div>

    <div class="cards">
        <div class="card">
            <h3>Jenis Barang</h3>
            <strong><?= $total_barang ?></strong>
        </div>

        <div class="card">
            <h3>Total Stok</h3>
            <strong><?= $total_stok ?></strong>
        </div>

        <div class="card">
            <h3>Stok Menipis</h3>
            <strong><?= $stok_menipis ?></strong>
        </div>
    </div>

    <div class="menu">
        <h3>Menu Utama</h3>

        <a href="barang.php">📦 Data Barang APD</a>
        <a href="stok_masuk.php">⬇️ Stok Masuk</a>
        <a href="stok_keluar.php">⬆️ Stok Keluar</a>
        <a href="laporan.php">📊 Laporan Stok</a>
        <a href="logout.php" class="logout">Keluar</a>
    </div>

</div>

</body>
</html>
