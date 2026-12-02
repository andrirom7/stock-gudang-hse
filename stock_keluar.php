
<?php
session_start();

if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit;
}

require_once "koneksi.php";

$pesan = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $barang_id = (int)($_POST["barang_id"] ?? 0);
    $departemen_id = (int)($_POST["departemen_id"] ?? 0);
    $jumlah = (int)($_POST["jumlah"] ?? 0);
    $keterangan = trim($_POST["keterangan"] ?? "");

    if ($barang_id > 0 && $departemen_id > 0 && $jumlah > 0) {
        $conn->begin_transaction();

        try {
            $stmt = $conn->prepare(
                "SELECT stok FROM barang WHERE id = ? FOR UPDATE"
            );
            $stmt->bind_param("i", $barang_id);
            $stmt->execute();
            $data = $stmt->get_result()->fetch_assoc();
            $stmt->close();

            if (!$data || $jumlah > (int)$data["stok"]) {
                throw new Exception("Stok tidak mencukupi.");
            }

            $stmt = $conn->prepare(
                "INSERT INTO stok_keluar
                (barang_id, departemen_id, jumlah, keterangan)
                VALUES (?, ?, ?, ?)"
            );
            $stmt->bind_param(
                "iiis",
                $barang_id,
                $departemen_id,
                $jumlah,
                $keterangan
            );
            $stmt->execute();
            $stmt->close();

            $stmt = $conn->prepare(
                "UPDATE barang SET stok = stok - ? WHERE id = ?"
            );
            $stmt->bind_param("ii", $jumlah, $barang_id);
            $stmt->execute();
            $stmt->close();

            $conn->commit();
            $pesan = "Stok keluar berhasil disimpan.";
        } catch (Throwable $e) {
            $conn->rollback();
            $pesan = $e->getMessage() === "Stok tidak mencukupi."
                ? $e->getMessage()
                : "Gagal menyimpan stok keluar.";
        }
    } else {
        $pesan = "Lengkapi semua data dengan benar.";
    }
}

$barang = $conn->query(
    "SELECT id, nama_barang, satuan, stok
     FROM barang ORDER BY nama_barang ASC"
);

$departemen = $conn->query(
    "SELECT id, nama_departemen
     FROM departemen ORDER BY nama_departemen ASC"
);
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Stok Keluar - STOCK GUDANG HSE</title>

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
    max-width: 600px;
    margin: auto;
    padding: 18px;
}

.box {
    background: white;
    padding: 20px;
    border-radius: 10px;
}

input, select, textarea, button {
    width: 100%;
    padding: 13px;
    margin: 8px 0;
    border: 1px solid #ccc;
    border-radius: 7px;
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
    padding: 12px;
    border-radius: 7px;
    margin-bottom: 12px;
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
    <h2>STOK KELUAR</h2>
    <small>GUDANG HSE - MAYORA JAYANTI 1</small>
</header>

<div class="container">

    <p><a href="dashboard.php">← Kembali ke Dashboard</a></p>

    <div class="box">
        <h3>Form Pengeluaran APD</h3>

        <?php if ($pesan !== ""): ?>
            <div class="pesan">
                <?= htmlspecialchars($pesan) ?>
            </div>
        <?php endif; ?>

        <form method="POST">

            <label>Nama Barang APD</label>
            <select name="barang_id" required>
                <option value="">-- Pilih Barang --</option>

                <?php while ($b = $barang->fetch_assoc()): ?>
                    <option value="<?= (int)$b["id"] ?>">
                        <?= htmlspecialchars($b["nama_barang"]) ?>
                        - Stok: <?= (int)$b["stok"] ?>
                        <?= htmlspecialchars($b["satuan"]) ?>
                    </option>
                <?php endwhile; ?>
            </select>

            <label>Departemen Pengambil</label>
            <select name="departemen_id" required>
                <option value="">-- Pilih Departemen --</option>

                <?php while ($d = $departemen->fetch_assoc()): ?>
                    <option value="<?= (int)$d["id"] ?>">
                        <?= htmlspecialchars($d["nama_departemen"]) ?>
                    </option>
                <?php endwhile; ?>
            </select>

            <label>Jumlah APD Keluar</label>
            <input type="number" name="jumlah"
                min="1" placeholder="Masukkan jumlah" required>

            <label>Keterangan</label>
            <textarea name="keterangan"
                placeholder="Contoh: Pengambilan APD karyawan"></textarea>

            <button type="submit">SIMPAN STOK KELUAR</button>

        </form>
    </div>

</div>

</body>
</html>
