
<?php
session_start();

if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit;
}

require_once "koneksi.php";

$pesan = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $kode = trim($_POST["kode_barang"] ?? "");
    $nama = trim($_POST["nama_barang"] ?? "");
    $satuan = trim($_POST["satuan"] ?? "PCS");
    $minimum = (int)($_POST["stok_minimum"] ?? 0);

    if ($kode !== "" && $nama !== "" && $minimum >= 0) {
        $stmt = $conn->prepare(
            "INSERT INTO barang
            (kode_barang, nama_barang, satuan, stok_minimum)
            VALUES (?, ?, ?, ?)"
        );

        $stmt->bind_param("sssi", $kode, $nama, $satuan, $minimum);

        if ($stmt->execute()) {
            $pesan = "Barang berhasil ditambahkan.";
        } else {
            $pesan = "Gagal. Kode barang mungkin sudah digunakan.";
        }
        $stmt->close();
    } else {
        $pesan = "Lengkapi semua data dengan benar.";
    }
}

$result = $conn->query(
    "SELECT * FROM barang ORDER BY nama_barang ASC"
);
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Data Barang APD</title>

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
    max-width: 900px;
    margin: auto;
    padding: 18px;
}

.box {
    background: white;
    padding: 18px;
    border-radius: 10px;
    margin-bottom: 18px;
}

input, select, button {
    width: 100%;
    padding: 12px;
    margin: 7px 0;
    border: 1px solid #ccc;
    border-radius: 6px;
    font-size: 14px;
}

button {
    background: #c40000;
    color: white;
    border: none;
    font-weight: bold;
}

.pesan {
    background: #fff0f0;
    padding: 10px;
    border-radius: 6px;
    margin-bottom: 12px;
}

.table-wrap { overflow-x: auto; }

table {
    width: 100%;
    border-collapse: collapse;
    min-width: 550px;
}

th, td {
    padding: 11px;
    border-bottom: 1px solid #ddd;
    text-align: left;
    font-size: 13px;
}

th { background: #f5f5f5; }

a {
    color: #c40000;
    text-decoration: none;
    font-weight: bold;
}
</style>
</head>

<body>

<header>
    <h2>DATA BARANG APD</h2>
    <small>STOCK GUDANG HSE - MAYORA JAYANTI 1</small>
</header>

<div class="container">

    <p><a href="dashboard.php">← Kembali ke Dashboard</a></p>

    <div class="box">
        <h3>Tambah Barang APD</h3>

        <?php if ($pesan !== ""): ?>
            <div class="pesan">
                <?= htmlspecialchars($pesan) ?>
            </div>
        <?php endif; ?>

        <form method="POST">
            <input type="text" name="kode_barang"
                placeholder="Kode Barang" required>

            <input type="text" name="nama_barang"
                placeholder="Nama Barang APD" required>

            <select name="satuan" required>
                <option value="PCS">PCS</option>
                <option value="PASANG">PASANG</option>
                <option value="BOX">BOX</option>
                <option value="UNIT">UNIT</option>
                <option value="ROLL">ROLL</option>
            </select>

            <input type="number" name="stok_minimum"
                placeholder="Batas Minimum Stok"
                min="0" value="0" required>

            <button type="submit">SIMPAN BARANG</button>
        </form>
    </div>

    <div class="box">
        <h3>Daftar Barang APD</h3>

        <div class="table-wrap">
            <table>
                <tr>
                    <th>No</th>
                    <th>Kode</th>
                    <th>Nama Barang</th>
                    <th>Satuan</th>
                    <th>Stok</th>
                    <th>Minimum</th>
                </tr>

                <?php if ($result && $result->num_rows > 0): ?>
                    <?php $no = 1; ?>
                    <?php while ($row = $result->fetch_assoc()): ?>
                    <tr>
                        <td><?= $no++ ?></td>
                        <td><?= htmlspecialchars($row["kode_barang"]) ?></td>
                        <td><?= htmlspecialchars($row["nama_barang"]) ?></td>
                        <td><?= htmlspecialchars($row["satuan"]) ?></td>
                        <td><?= (int)$row["stok"] ?></td>
                        <td><?= (int)$row["stok_minimum"] ?></td>
                    </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="6">Belum ada barang.</td>
                    </tr>
                <?php endif; ?>
            </table>
        </div>
    </div>

</div>

</body>
</html>
