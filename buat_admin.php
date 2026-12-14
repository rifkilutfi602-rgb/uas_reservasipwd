<?php
require_once "koneksi.php";

$username = "admin";
$password = "admin123";
$nama = "Administrator";

$hash = password_hash($password, PASSWORD_DEFAULT);

$query = "INSERT INTO admin (username, password, nama) VALUES (?, ?, ?)";
$stmt = mysqli_prepare($koneksi, $query);

mysqli_stmt_bind_param($stmt, "sss", $username, $hash, $nama);

if (mysqli_stmt_execute($stmt)) {
    echo "Akun " . htmlspecialchars($username) . " berhasil ditambahkan";
} else {
    echo "Gagal: " . htmlspecialchars(mysqli_stmt_error($stmt));
}