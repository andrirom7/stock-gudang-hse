
<?php
session_start();

if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit;
}

require_once "koneksi.php";

$barang = $conn->query(
    "SELECT kode_barang, nama_barang, satuan, stok, stok_minimum
     FROM barang
     ORDER BY nama_barang ASC"
);

$riwayat = $conn->query(
    "SELECT sk.tanggal, b.nama_barang, d.nama_departemen,
            sk.jumlah, sk.keterangan
     FROM stok_keluar sk
     JOIN barang b ON sk.barang_id = b.id
     JOIN departemen d ON sk.departemen_id = d.id
     ORDER BY sk.tanggal DESC
     LIMIT 100"
);
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Laporan Stok - STOCK GUDANG HSE</title>

<style>
* { box-sizing: border-box; }

body {
    margin: 0;
    font-family: Arial, sans-serif;
    background: #f3f4f6;
    color: #333;
}

header {
    background: #c40000;
    color: white;
    padding: 18px;
}

header h2 { margin: 0 0 5px; }

.container {
    max-width: 1000px;
    margin: auto;
    padding: 18px;
}

.box {
    background: white;
    padding: 16px;
    border-radius: 10px;
    margin-bottom: 18px;
}

.table-wrap { overflow-x: auto; }

table {
    width: 100%;
    min-width: 600px;
    border-collapse: collapse;
}

th, td {
    padding: 11px;
    border-bottom: 1px solid #ddd;
    text-align: left;
    font-size: 13px;
}

th { background: #f5f5f5; }

.menipis {
    color: #c40000;
    font-weight: bold;
}

.aman {
    color: #168044;
    font-weight: bold;
}

a {
    color: #c40000;
    text-decoration: none;
    font-weight: bold;
}
</style>
</head>

<body>

<header>
    <h2>LAPORAN PERSEDIAAN APD</h2>
    <small>STOCK GUDANG HSE - MAYORA JAYANTI 1</small>
</header>

<div class="container">

    <p><a href="dashboard.php">← Kembali ke Dashboard</a></p>

    <div class="box">
        <h3>Daftar Sisa Stok APD</h3>

        <div class="table-wrap">
            <table>
                <tr>
                    <th>No</th>
                    <th>Kode</th>
                    <th>Nama APD</th>
                    <th>Satuan</th>
                    <th>Sisa Stok</th>
                    <th>Stok Minimum</th>
                    <th>Status</th>
                </tr>

                <?php if ($barang && $barang->num_rows > 0): ?>
                    <?php $no = 1; ?>
                    <?php while ($b = $barang->fetch_assoc()): ?>
                        <tr>
                            <td><?= $no++ ?></td>
                            <td><?= htmlspecialchars($b["kode_barang"]) ?></td>
                            <td><?= htmlspecialchars($b["nama_barang"]) ?></td>
                            <td><?= htmlspecialchars($b["satuan"]) ?></td>
                            <td><?= (int)$b["stok"] ?></td>
                            <td><?= (int)$b["stok_minimum"] ?></td>
                            <td>
                                <?php if ((int)$b["stok"] <= (int)$b["stok_minimum"]): ?>
                                    <span class="menipis">STOK MENIPIS</span>
                                <?php else: ?>
                                    <span class="aman">AMAN</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="7">Belum ada data barang.</td>
                    </tr>
                <?php endif; ?>
            </table>
        </div>
    </div>

    <div class="box">
        <h3>Riwayat Pengeluaran APD</h3>

        <div class="table-wrap">
            <table>
                <tr>
                    <th>Tanggal</th>
                    <th>Nama APD</th>
                    <th>Departemen</th>
                    <th>Jumlah</th>
                    <th>Keterangan</th>
                </tr>

                <?php if ($riwayat && $riwayat->num_rows > 0): ?>
                    <?php while ($r = $riwayat->fetch_assoc()): ?>
                        <tr>
                            <td><?= htmlspecialchars($r["tanggal"]) ?></td>
                            <td><?= htmlspecialchars($r["nama_barang"]) ?></td>
                            <td><?= htmlspecialchars($r["nama_departemen"]) ?></td>
                            <td><?= (int)$r["jumlah"] ?></td>
                            <td><?= htmlspecialchars($r["keterangan"] ?? "-") ?></td>
                        </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="5">Belum ada riwayat pengeluaran.</td>
                    </tr>
                <?php endif; ?>
            </table>
        </div>
    </div>

</div>

</body>
</html>
