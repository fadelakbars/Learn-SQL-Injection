<?php
$host = '127.0.0.1';
$user = 'root';
$pass = ''; 
$db   = 'php_sql_injection';

// Matikan pelaporan error mysqli yang menyebabkan Fatal Error (agar bisa ditangkap manual)
mysqli_report(MYSQLI_REPORT_OFF);

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}
?>