<?php
session_start();
require_once "koneksi.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: login.php");
    exit;
}

$username = trim($_POST["username"] ?? "");
$password = $_POST["password"] ?? "";

$stmt = mysqli_prepare($koneksi, "SELECT id, username, password, nama FROM admin WHERE username = ? LIMIT 1");
mysqli_stmt_bind_param($stmt, "s", $username);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$admin = mysqli_fetch_assoc($result);

if ($admin && password_verify($password, $admin["password"])) {
    $_SESSION["login"] = true;
    $_SESSION["admin_id"] = $admin["id"];
    $_SESSION["nama"] = $admin["nama"];
    header("Location: data_anggota.php");
    exit;
}

$_SESSION["error"] = "Username atau password salah.";
header("Location: login.php");
exit;