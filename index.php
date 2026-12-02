
<?php
session_start();

if (isset($_SESSION['user_id'])) {
    header("Location: dashboard.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>STOCK GUDANG HSE</title>

<style>
* {
    box-sizing: border-box;
}

body {
    margin: 0;
    font-family: Arial, sans-serif;
    background: #f1f3f5;
    min-height: 100vh;
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 20px;
}

.login {
    background: white;
    width: 100%;
    max-width: 400px;
    padding: 30px;
    border-radius: 16px;
    box-shadow: 0 5px 25px #0001;
}

.logo {
    background: #c40000;
    color: white;
    width: 65px;
    height: 65px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: auto;
    font-weight: bold;
    font-size: 22px;
}

h2 {
    text-align: center;
    color: #c40000;
    margin-bottom: 5px;
}

.sub {
    text-align: center;
    color: #777;
    font-size: 13px;
    margin-bottom: 28px;
}

label {
    display: block;
    margin: 15px 0 7px;
    font-weight: bold;
    font-size: 14px;
}

input {
    width: 100%;
    padding: 13px;
    border: 1px solid #ddd;
    border-radius: 8px;
    font-size: 15px;
}

button {
    width: 100%;
    margin-top: 22px;
    padding: 14px;
    border: 0;
    border-radius: 8px;
    background: #c40000;
    color: white;
    font-weight: bold;
    font-size: 15px;
}

.footer {
    text-align: center;
    color: #999;
    font-size: 11px;
    margin-top: 25px;
}
</style>
</head>

<body>

<div class="login">

    <div class="logo">HSE</div>

    <h2>STOCK GUDANG HSE</h2>

    <div class="sub">
        Sistem Informasi Persediaan APD
    </div>

    <form action="login.php" method="POST">

        <label>Username</label>
        <input type="text" name="username"
        placeholder="Masukkan username" required>

        <label>Password</label>
        <input type="password" name="password"
        placeholder="Masukkan password" required>

        <button type="submit">MASUK SISTEM</button>

    </form>

    <div class="footer">
        PT MAYORA INDAH Tbk<br>
        HSE MANAGEMENT SYSTEM
    </div>

</div>

</body>
</html>
