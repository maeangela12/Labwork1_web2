<?php
session_start();
require_once 'db.php';


if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $profile_picture = 'default.png'; 

    if (!empty($name) && !empty($email) && !empty($password)) {
        
        
        $checkStmt = $conn->prepare("SELECT id FROM users WHERE email = ?");
        if ($checkStmt) {
            $checkStmt->bind_param("s", $email);
            $checkStmt->execute();
            $checkResult = $checkStmt->get_result();

            if ($checkResult->num_rows > 0) {
                $error = "An account with this email already exists.";
            } else {
                
               
                if (isset($_FILES['profile_picture']) && $_FILES['profile_picture']['error'] === UPLOAD_ERR_OK) {
                    $allowedTypes = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
                    $maxSize = 2 * 1024 * 1024; // 2MB limit

                    $fileType = mime_content_type($_FILES['profile_picture']['tmp_name']);
                    $fileSize = $_FILES['profile_picture']['size'];

                    if (!in_array($fileType, $allowedTypes)) {
                        $error = "Only JPG, PNG, GIF, or WEBP images are allowed.";
                    } elseif ($fileSize > $maxSize) {
                        $error = "Image must be smaller than 2MB.";
                    } else {
                        // Gumawa ng uploads folder kung wala pa
                        if (!is_dir(__DIR__ . '/uploads')) {
                            mkdir(__DIR__ . '/uploads', 0777, true);
                        }

                        $ext = pathinfo($_FILES['profile_picture']['name'], PATHINFO_EXTENSION);
                        $newFileName = uniqid('user_', true) . '.' . strtolower($ext);
                        $destination = __DIR__ . '/uploads/' . $newFileName;

                        if (move_uploaded_file($_FILES['profile_picture']['tmp_name'], $destination)) {
                            $profile_picture = $newFileName;
                        } else {
                            $error = "Failed to save the uploaded image.";
                        }
                    }
                }

               
                if (empty($error)) {
                    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

                    $stmt = $conn->prepare("INSERT INTO users (name, email, password, profile_picture) VALUES (?, ?, ?, ?)");
                    if ($stmt) {
                        $stmt->bind_param("ssss", $name, $email, $hashed_password, $profile_picture);

                        if ($stmt->execute()) {
                            header("Location: index.php?msg=" . urlencode("New user added successfully!"));
                            exit;
                        } else {
                            $error = "Database Insert Error: " . $stmt->error;
                        }
                        $stmt->close();
                    } else {
                        $error = "Prepare Error: " . $conn->error;
                    }
                }
            }
            $checkStmt->close();
        } else {
            $error = "Database Check Error: " . $conn->error;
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
    <title>Add New User</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container" style="max-width:480px; margin-top:40px;">

    <a href="index.php" class="top-link">← Back to User List</a>
    <h1>Add New User</h1>

    <div class="card">
        <?php if ($error): ?>
            <div class="error-msg"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>

        <form action="create.php" method="POST" enctype="multipart/form-data">
            <label>Full Name</label>
            <input type="text" name="name" required placeholder="John Doe">

            <label>Email Address</label>
            <input type="email" name="email" required placeholder="name@example.com">

            <label>Password</label>
            <input type="password" name="password" required placeholder="Enter password">

            <label>Profile Picture (Optional)</label>
            <input type="file" name="profile_picture" accept="image/*">

            <button type="submit" class="btn">Add User</button>
        </form>
    </div>

</div>
</body>
</html>