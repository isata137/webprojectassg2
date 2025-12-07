<?php
require 'db.php';

$msg = '';
// Fetch roles for select
$rolesRes = $mysqli->query("SELECT id, name FROM roles");

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $role_id = (int)$_POST['role_id'];

    if ($name === '' || $email === '' || $password === '') {
        $msg = "All fields required.";
    } else {
        $hash = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $mysqli->prepare("INSERT INTO users (name, email, password, role_id) VALUES (?, ?, ?, ?)");
        $stmt->bind_param('sssi', $name, $email, $hash, $role_id);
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
<head><meta charset="utf-8"><title>Create User</title></head>
<body>
  <h1>Create User</h1>
  <?php if($msg): ?><p style="color:red;"><?=htmlspecialchars($msg)?></p><?php endif; ?>
  <form method="post">
    <label>Name: <input name="name" required></label><br><br>
    <label>Email: <input name="email" type="email" required></label><br><br>
    <label>Password: <input name="password" type="password" required></label><br><br>
    <label>Role: 
      <select name="role_id">
        <?php while($r = $rolesRes->fetch_assoc()): ?>
          <option value="<?= $r['id'] ?>"><?= htmlspecialchars($r['name']) ?></option>
        <?php endwhile; ?>
      </select>
    </label><br><br>
    <button type="submit">Create</button>
  </form>
  <p><a href="index.php">Back</a></p>
</body>
</html>
