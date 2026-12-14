<?php
session_start();
if (!empty($_SESSION["login"])) {
    header("Location: data_anggota.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Login Admin</title>
</head>
<body>
<h2>Login Admin</h2>

<?php if (!empty($_SESSION["error"])): ?>
<p><?= htmlspecialchars($_SESSION["error"]) ?></p>
<?php unset($_SESSION["error"]); endif; ?>

<form action="proses_login.php" method="POST">
<label>Username</label><br>
<input type="text" name="username" required><br><br>

<label>Password</label><br>
<input type="password" name="password" required><br><br>

<button type="submit">Login</button>
</form>
</body>
</html>