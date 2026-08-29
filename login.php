<?php
session_start();
require_once 'db.php';


if (isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit;
}

$error = '';
$msg = isset($_GET['msg']) ? $_GET['msg'] : '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    if (!empty($email) && !empty($password)) {
        $stmt = $conn->prepare("SELECT id, name, email, password FROM users WHERE email = ?");
        if ($stmt) {
            $stmt->bind_param("s", $email);
            $stmt->execute();
            $result = $stmt->get_result();
            $user = $result->fetch_assoc();
            $stmt->close();

            if ($user && password_verify($password, $user['password'])) {
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['user_name'] = $user['name'];
                header("Location: index.php");
                exit;
            } else {
                $error = "Invalid email or password.";
            }
        } else {
            $error = "Database query failed.";
        }
    } else {
        $error = "Please fill in all fields.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container" style="max-width:400px; margin-top:60px;">

    <h1>Welcome Back</h1>

    <div class="card">
        <?php if ($msg): ?>
            <div class="welcome-badge" style="display:block; margin-bottom:15px;"><?= htmlspecialchars($msg) ?></div>
        <?php endif; ?>

        <?php if ($error): ?>
            <div class="error-msg"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>

        <form action="login.php" method="POST">
            <label>Email Address</label>
            <input type="email" name="email" required placeholder="enter your email">

            <label>Password</label>
            <input type="password" name="password" required placeholder="enter your password">

            <button type="submit" class="btn">Login</button>
        </form>

        <p style="margin-top: 15px; font-size: 14px; text-align: center;">
            Don't have an account? <a href="create.php" style="color: #1e40af; font-weight: 600;">Register here</a>
        </p>
    </div>

</div>
</body>
</html>