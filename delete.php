<?php
include 'db.php';

$id = $_GET['id'] ?? null;

if ($id) {
   
    $stmt = $conn->prepare("SELECT profile_picture FROM users WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $user = $stmt->get_result()->fetch_assoc();
    $stmt->close();

    $stmt = $conn->prepare("DELETE FROM users WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $stmt->close();

    if (!empty($user['profile_picture'])) {
        $filePath = __DIR__ . '/uploads/' . $user['profile_picture'];
        if (file_exists($filePath)) {
            unlink($filePath);
        }
    }
}

header("Location: index.php");
exit;
?>