<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container" style="max-width:480px; margin-top:60px; text-align:center;">

    <div class="card">
        <div class="welcome-badge">Signed in</div>
        <h1 style="font-size:24px;">Welcome, <?= htmlspecialchars($_SESSION['user_name']) ?> 👋</h1>
        <p style="color:#6b8f79; margin-top:8px;">You're logged in to your account.</p>

        <a href="index.php" class="btn" style="margin-top:24px; width:100%;">View Users</a>
        <a href="logout.php" class="btn btn-danger" style="margin-top:12px; width:100%;">Logout</a>
    </div>

</div>
</body>
</html>