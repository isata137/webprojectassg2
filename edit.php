<?php
require 'db.php';
$id = (int)($_GET['id'] ?? 0);
if ($id <= 0) { header("Location: index.php"); exit; }

$msg = '';
// fetch roles and user
$rolesRes = $mysqli->query("SELECT id, name FROM roles");
$stmt = $mysqli->prepare("SELECT id, name, email, role_id FROM users WHERE id = ?");
$stmt->bind_param('i', $id);
$stmt->execute();
$user = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$user) { header("Location: index.php"); exit; }

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $role_id = (int)$_POST['role_id'];
    $password = $_POST['password'];

    if ($name === '' || $email === '') { $msg = "Name and email required."; }
    else {
        if ($password !== '') {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $mysqli->prepare("UPDATE users SET name=?, email=?, password=?, role_id=? WHERE id=?");
            $stmt->bind_param('sssii', $name, $email, $hash, $role_id, $id);
        } else {
            $stmt = $mysqli->prepare("UPDATE users SET name=?, email=?, role_id=? WHERE id=?");
            $stmt->bind_param('ssii', $name, $email, $role_id, $id);
        }
        if ($stmt->execute()) {
            header("Location: index.php");
            exit;
        } else {
            $msg = "Error: " . $mysqli->error;
        }
    }
}
?>
<!doctype html>
<html>
<head><meta charset="utf-8"><title>Edit User</title></head>
<body>
  <h1>Edit User</h1>
  <?php if($msg): ?><p style="color:red;"><?=htmlspecialchars($msg)?></p><?php endif; ?>
  <form method="post">
    <label>Name: <input name="name" value="<?=htmlspecialchars($user['name'])?>" required></label><br><br>
    <label>Email: <input name="email" type="email" value="<?=htmlspecialchars($user['email'])?>" required></label><br><br>
    <label>New Password (leave blank to keep): <input name="password" type="password"></label><br><br>
    <label>Role: 
      <select name="role_id">
        <?php 
        // reset roles pointer
        $rolesRes->data_seek(0);
        while($r = $rolesRes->fetch_assoc()): ?>
          <option value="<?= $r['id'] ?>" <?= $r['id'] == $user['role_id'] ? 'selected' : '' ?>>
            <?= htmlspecialchars($r['name']) ?>
          </option>
        <?php endwhile; ?>
      </select>
    </label><br><br>
    <button type="submit">Save</button>
  </form>
  <p><a href="index.php">Back</a></p>
</body>
</html>
