<?php
session_start();
if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Dashboard</title>
</head>
<body>
<h2>Welcome, <?= htmlspecialchars($_SESSION['user']['name']) ?>!</h2>
<p>Your email: <?= htmlspecialchars($_SESSION['user']['email']) ?></p>
<a href="logout.php">Logout</a>
</body>
</html>
