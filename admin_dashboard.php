<?php
session_start();
require 'db.php';

// Redirect if not logged in or not admin
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') {
    header("Location: login.php");
    exit;
}

// Handle Add Player
if (isset($_POST['add'])) {
    $name = trim($_POST['name']);
    $position = trim($_POST['position']);
    $club = trim($_POST['club']);
    $country = trim($_POST['country']);

    $stmt = $conn->prepare("INSERT INTO players (name, position, club, country) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("ssss", $name, $position, $club, $country);
    $stmt->execute();
    $stmt->close();
}

// Handle Delete Player
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $stmt = $conn->prepare("DELETE FROM players WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $stmt->close();
}

// Handle Edit Player
if (isset($_POST['edit'])) {
    $id = intval($_POST['id']);
    $name = trim($_POST['name']);
    $position = trim($_POST['position']);
    $club = trim($_POST['club']);
    $country = trim($_POST['country']);

    $stmt = $conn->prepare("UPDATE players SET name=?, position=?, club=?, country=? WHERE id=?");
    $stmt->bind_param("ssssi", $name, $position, $club, $country, $id);
    $stmt->execute();
    $stmt->close();
}

// Fetch all players
$result = $conn->query("SELECT * FROM players ORDER BY id DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Admin Dashboard - Jay Football Agency</title>
<style>
body { font-family: 'Poppins', sans-serif; margin:0; background:#f4f4f4; }
.header { background:#0d6a34; color:#fff; padding:15px 20px; display:flex; justify-content:space-between; align-items:center; }
.header h2 { margin:0; }
.header a { color:#fff; text-decoration:none; background:#075024; padding:8px 15px; border-radius:5px; transition:0.3s; }
.header a:hover { background:#0a3d17; }

.container { padding:20px; max-width:1000px; margin:auto; }

table { width:100%; border-collapse:collapse; margin-top:20px; background:#fff; box-shadow:0 2px 8px rgba(0,0,0,0.1); }
table th, table td { padding:12px; text-align:left; border-bottom:1px solid #ddd; }
table th { background:#0d6a34; color:#fff; }
table tr:hover { background:#f1f1f1; }

form { margin-top:20px; background:#fff; padding:20px; border-radius:10px; box-shadow:0 2px 8px rgba(0,0,0,0.1); }
form input { padding:10px; margin:5px 0; width:100%; border-radius:6px; border:1px solid #aaa; }
form button { padding:10px 20px; background:#0d6a34; color:#fff; border:none; border-radius:6px; cursor:pointer; transition:0.3s; }
form button:hover { background:#0a4e28; }
.action-links a { margin-right:10px; color:#0d6a34; text-decoration:none; font-weight:bold; }
.action-links a:hover { text-decoration:underline; }

h3 { margin-top:0; }
</style>
</head>
<body>

<div class="header">
    <h2>Admin Dashboard</h2>
    <a href="logout.php">Logout</a>
</div>

<div class="container">
    <p>Welcome, <?= htmlspecialchars($_SESSION['user']['name']) ?>!</p>

    <h3>Add New Player</h3>
    <form method="POST">
        <input type="text" name="name" placeholder="Player Name" required>
        <input type="text" name="position" placeholder="Position">
        <input type="text" name="club" placeholder="Club">
        <input type="text" name="country" placeholder="Country">
        <button type="submit" name="add">Add Player</button>
    </form>

    <h3>Players List</h3>
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Position</th>
                <th>Club</th>
                <th>Country</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
        <?php if ($result->num_rows > 0): ?>
            <?php while($player = $result->fetch_assoc()): ?>
                <tr>
                    <td><?= $player['id'] ?></td>
                    <td><?= htmlspecialchars($player['name']) ?></td>
                    <td><?= htmlspecialchars($player['position']) ?></td>
                    <td><?= htmlspecialchars($player['club']) ?></td>
                    <td><?= htmlspecialchars($player['country']) ?></td>
                    <td class="action-links">
                        <a href="edit_player.php?id=<?= $player['id'] ?>">Edit</a>
                        <a href="?delete=<?= $player['id'] ?>" onclick="return confirm('Are you sure?')">Delete</a>
                    </td>
                </tr>
            <?php endwhile; ?>
        <?php else: ?>
            <tr><td colspan="6" style="text-align:center;">No players found.</td></tr>
        <?php endif; ?>
        </tbody>
    </table>
</div>

</body>
</html>
