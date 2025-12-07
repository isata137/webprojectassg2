<?php
require 'db.php';
$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);
    $role = 'user'; // default role for normal users

    // Check if email already exists
    $check = $conn->prepare("SELECT id FROM users WHERE email = ? LIMIT 1");
    $check->bind_param("s", $email);
    $check->execute();
    $check->store_result();

    if ($check->num_rows > 0) {
        $message = "Email already registered!";
    } else {
        // Hash password
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

        // Insert new user
        $insert = $conn->prepare("INSERT INTO users (name, email, password, role) VALUES (?, ?, ?, ?)");
        $insert->bind_param("ssss", $name, $email, $hashedPassword, $role);

        if ($insert->execute()) {
            $message = "Registration successful! You can now <a href='login.php'>login</a>.";
        } else {
            $message = "Error: " . $insert->error;
        }
    }

    $check->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Register - Jay Football Agency</title>

<style>
    body {
        margin: 0;
        padding: 0;
        font-family: 'Poppins', sans-serif;
        height: 100vh;
        display: flex;
        justify-content: center;
        align-items: center;
        background: url('https://images.unsplash.com/photo-1607603750680-136c6f59f9c5?auto=format&fit=crop&w=1500&q=80') 
            no-repeat center/cover;
        position: relative;
    }
    .overlay {
        position: absolute;
        width: 100%;
        height: 100%;
        background: rgba(0,0,0,0.55);
        top: 0;
        left: 0;
        z-index: 1;
    }
    .container {
        position: relative;
        z-index: 2;
        width: 360px;
        padding: 40px;
        background: rgba(255,255,255,0.95);
        border-radius: 16px;
        box-shadow: 0 8px 20px rgba(0,0,0,0.3);
        animation: fadeIn 0.7s ease-in-out;
    }
    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(20px); }
        to { opacity: 1; transform: translateY(0); }
    }

    .logo img {
        width: 150px;
        display: block;
        margin: 0 auto 15px auto;
    }

    .subtitle { text-align: center; font-size: 14px; color: #333; margin-bottom: 25px; }
    input { width: 100%; padding: 12px; margin-bottom: 15px; border-radius: 8px; border: 1px solid #aaa; font-size: 15px; }
    button { width: 100%; padding: 12px; background: #0d6a34; color: #fff; font-size: 16px; font-weight: bold; border: none; border-radius: 8px; cursor: pointer; transition: 0.3s; }
    button:hover { background: #0a4e28; }

    .message { text-align: center; margin-bottom: 15px; font-size: 14px; color: red; }
    .message a { color: #0d6a34; font-weight: bold; text-decoration: none; }
    .message a:hover { text-decoration: underline; }

    .login-link { text-align: center; font-size: 14px; margin-top: 15px; }
    .login-link a { color: #0d6a34; text-decoration: none; font-weight: 500; }
    .login-link a:hover { text-decoration: underline; }

</style>
</head>
<body>

<div class="overlay"></div>

<div class="container">

    <div class="logo">
        <img src="images/logo.png" alt="Jay Football Agency Logo">
    </div>

    <div class="subtitle">Register a New Account</div>

    <?php if ($message): ?>
        <p class="message"><?= $message ?></p>
    <?php endif; ?>

    <form method="POST">
        <input type="text" name="name" placeholder="Full Name" required>
        <input type="email" name="email" placeholder="Email Address" required>
        <input type="password" name="password" placeholder="Password" required>
        <button type="submit">Register</button>
    </form>

    <div class="login-link">
        Already have an account? <a href="login.php">Login here</a>
    </div>

</div>

</body>
</html>
