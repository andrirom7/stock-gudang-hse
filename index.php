
<?php
session_start();
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>STOCK GUDANG HSE</title>
<style>
*{box-sizing:border-box}
body{
    margin:0;
    font-family:Arial,sans-serif;
    background:#f1f4f8;
    color:#243247;
}
.header{
    background:#b90016;
    color:white;
    padding:25px 20px;
    text-align:center;
}
.header h1{margin:0;font-size:25px}
.header p{margin:8px 0 0;font-size:13px}
.container{
    max-width:950px;
    margin:25px auto;
    padding:15px;
}
.card{
    background:white;
    padding:25px;
    border-radius:12px;
    box-shadow:0 3px 12px #00000012;
}
.menu{
    display:grid;
    grid-template-columns:repeat(auto-fit,minmax(180px,1fr));
    gap:15px;
    margin-top:20px;
}
.item{
    background:#fff4f4;
    border:1px solid #f0d1d5;
    padding:22px;
    border-radius:10px;
    text-align:center;
}
.item h3{color:#b90016;margin:5px}
.item p{font-size:13px;color:#667}
.footer{
    text-align:center;
    padding:20px;
    font-size:12px;
    color:#777;
}
</style>
</head>
<body>

<div class="header">
    <h1>STOCK GUDANG HSE</h1>
    <p>PT MAYORA INDAH Tbk | JAYANTI 1</p>
    <p>HEALTH, SAFETY & ENVIRONMENT</p>
</div>

<div class="container">
    <div class="card">
        <h2>Dashboard Gudang HSE</h2>
        <p>Selamat datang di sistem pengelolaan stok APD dan perlengkapan HSE.</p>

        <div class="menu">
            <div class="item">
                <h3>STOK MASUK</h3>
                <p>Pencatatan barang masuk gudang</p>
            </div>

            <div class="item">
                <h3>STOK KELUAR</h3>
                <p>Pencatatan pengambilan barang</p>
            </div>

            <div class="item">
                <h3>DATA BARANG</h3>
                <p>Daftar APD dan perlengkapan HSE</p>
            </div>

            <div class="item">
                <h3>LAPORAN</h3>
                <p>Informasi stok dan riwayat transaksi</p>
            </div>
        </div>
    </div>
</div>

<div class="footer">
    STOCK GUDANG HSE © 2026 | MAYORA JAYANTI 1
</div>

</body>
</html>
