
<?php

$host = "sql304.infinityfree.com";
$user = "if0_43547892";
$pass = "andrisukses1";
$db   = "if0_43547892_stockhse";

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("Koneksi database gagal: " . $conn->connect_error);
}

$conn->set_charset("utf8mb4");

?>
