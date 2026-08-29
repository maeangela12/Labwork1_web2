<?php
include 'db.php';

$id = $_GET['id'] ?? null;
if (!$id) {
    header("Location: index.php");
    exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $newProfilePicture = null;
    $uploadedNewFile = false;

    // Handle new file upload if provided
    if (isset($_FILES['profile_picture']) && $_FILES['profile_picture']['error'] === UPLOAD_ERR_OK) {

        $allowedTypes = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
        $maxSize = 2 * 1024 * 1024; // 2MB

        $fileType = mime_content_type($_FILES['profile_picture']['tmp_name']);
        $fileSize = $_FILES['profile_picture']['size'];

        if (!in_array($fileType, $allowedTypes)) {
            $error = "Only JPG, PNG, GIF, or WEBP images are allowed.";
        } elseif ($fileSize > $maxSize) {
            $error = "Image must be smaller than 2MB.";
        } else {
            $ext = pathinfo($_FILES['profile_picture']['name'], PATHINFO_EXTENSION);
            $newFileName = uniqid('user_', true) . '.' . strtolower($ext);
            $destination = __DIR__ . '/uploads/' . $newFileName;

            if (move_uploaded_file($_FILES['profile_picture']['tmp_name'], $destination)) {
                $newProfilePicture = $newFileName;
                $uploadedNewFile = true;
            } else {
                $error = "Failed to save the uploaded image.";
            }
        }
    }

    if ($error === '') {
       
        $stmt = $conn->prepare("SELECT profile_picture FROM users WHERE id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $oldData = $stmt->get_result()->fetch_assoc();
        $stmt->close();

        if (!empty($_POST['password'])) {
            $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
            if ($uploadedNewFile) {
                $stmt = $conn->prepare("UPDATE users SET name = ?, email = ?, password = ?, profile_picture = ? WHERE id = ?");
                $stmt->bind_param("ssssi", $name, $email, $password, $newProfilePicture, $id);
            } else {
                $stmt = $conn->prepare("UPDATE users SET name = ?, email = ?, password = ? WHERE id = ?");
                $stmt->bind_param("sssi", $name, $email, $password, $id);
            }
        } else {
            if ($uploadedNewFile) {
                $stmt = $conn->prepare("UPDATE users SET name = ?, email = ?, profile_picture = ? WHERE id = ?");
                $stmt->bind_param("sssi", $name, $email, $newProfilePicture, $id);
            } else {
                $stmt = $conn->prepare("UPDATE users SET name = ?, email = ? WHERE id = ?");
                $stmt->bind_param("ssi", $name, $email, $id);
            }
        }

        $stmt->execute();
        $stmt->close();

        
        if ($uploadedNewFile && !empty($oldData['profile_picture'])) {
            $oldPath = __DIR__ . '/uploads/' . $oldData['profile_picture'];
            if (file_exists($oldPath)) {
                unlink($oldPath);
            }
        }

        header("Location: index.php");
        exit;
    }
}

$stmt = $conn->prepare("SELECT * FROM users WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();
$stmt->close();

if (!$user) {
    header("Location: index.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit User</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container" style="max-width:480px;">

    <a href="index.php" class="top-link">&larr; Back to list</a>
    <h1>Edit User</h1>

    <div class="card">
        <?php if ($error): ?>
            <div class="error-msg"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>

        <?php if (!empty($user['profile_picture'])): ?>
            <img src="uploads/<?= htmlspecialchars($user['profile_picture']) ?>"
                 alt="Profile picture"
                 style="width:80px; height:80px; border-radius:50%; object-fit:cover; margin-bottom:16px; border:2px solid #333338;">
        <?php endif; ?>

        <form action="edit.php?id=<?= $user['id'] ?>" method="POST" enctype="multipart/form-data">
            <label>Name</label>
            <input type="text" name="name" value="<?= htmlspecialchars($user['name']) ?>" required>

            <label>Email</label>
            <input type="email" name="email" value="<?= htmlspecialchars($user['email']) ?>" required>

            <label>Password (leave blank to keep current)</label>
            <input type="password" name="password">

            <label>Profile Picture (leave blank to keep current)</label>
            <input type="file" name="profile_picture" accept="image/*">

            <button type="submit" class="btn">Update User</button>
        </form>
    </div>

</div>
</body>
</html>