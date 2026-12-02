
<?php
require_once "koneksi.php";

$pesan = "";

$cek = $conn->query("SELECT COUNT(*) AS total FROM users");
$total = (int)$cek->fetch_assoc()["total"];

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    if ($total > 0) {
        $pesan = "Akun sudah pernah dibuat. Setup tidak dapat diulang.";
    } else {
        $nama = trim($_POST["nama"] ?? "");
        $username = trim($_POST["username"] ?? "");
        $password = $_POST["password"] ?? "";

        if ($nama === "" || $username === "" || strlen($password) < 8) {
            $pesan = "Lengkapi data. Password minimal 8 karakter.";
        } else {
            $hash = password_hash($password, PASSWORD_DEFAULT);

            $stmt = $conn->prepare(
                "INSERT INTO users (nama, username, password, role)
                 VALUES (?, ?, ?, 'admin')"
            );

            $stmt->bind_param("sss", $nama, $username, $hash);

            if ($stmt->execute()) {
                $pesan = "Admin berhasil dibuat. Silakan login.";
                $total = 1;
            } else {
                $pesan = "Gagal membuat akun Admin.";
            }

            $stmt->close();
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Setup Admin - STOCK GUDANG HSE</title>

<style>
body {
    margin: 0;
    padding: 20px;
    background: #f2f3f5;
    font-family: Arial, sans-serif;
}

.box {
    max-width: 400px;
    margin: 50px auto;
    background: white;
    padding: 25px;
    border-radius: 12px;
}

h2 {
    color: #c40000;
    text-align: center;
}

input, button {
    width: 100%;
    padding: 13px;
    margin: 8px 0;
    box-sizing: border-box;
    border: 1px solid #ccc;
    border-radius: 7px;
}

button {
    background: #c40000;
    color: white;
    border: none;
    font-weight: bold;
}

.pesan {
    padding: 12px;
    background: #fff0f0;
    border-radius: 7px;
    margin-bottom: 15px;
}
</style>
</head>

<body>

<div class="box">

    <h2>STOCK GUDANG HSE</h2>
    <p style="text-align:center">
        Pembuatan Akun Admin Pertama
    </p>

    <?php if ($pesan !== ""): ?>
        <div class="pesan">
            <?= htmlspecialchars($pesan) ?>
        </div>
    <?php endif; ?>

    <?php if ($total === 0): ?>

    <form method="POST">

        <input type="text" name="nama"
            placeholder="Nama Admin" required>

        <input type="text" name="username"
            placeholder="Username Admin" required>

        <input type="password" name="password"
            placeholder="Password minimal 8 karakter"
            minlength="8" required>

        <button type="submit">BUAT AKUN ADMIN</button>

    </form>

    <?php else: ?>

        <p>Akun Admin sudah tersedia.</p>

        <a href="login.php">Menuju Login</a>

    <?php endif; ?>

</div>

</body>
</html>
