<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

require_once 'db.php';

$search = isset($_GET['search']) ? trim($_GET['search']) : '';
$result = false;

if ($search != '') {
    $stmt = $conn->prepare("SELECT id, name, email, profile_picture, created_at FROM users WHERE name LIKE ? OR email LIKE ? ORDER BY id DESC");
    if ($stmt) {
        $searchTerm = "%" . $search . "%";
        $stmt->bind_param("ss", $searchTerm, $searchTerm);
        $stmt->execute();
        $result = $stmt->get_result();
    }
} else {
    $sql = "SELECT id, name, email, profile_picture, created_at FROM users ORDER BY id DESC";
    $result = $conn->query($sql);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User List</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
            <h1>User Registration System</h1>
            <div>
                <span class="welcome-badge">Hi, <?= htmlspecialchars($_SESSION['user_name']) ?></span>
                <a href="logout.php" class="btn btn-danger" style="padding: 8px 16px; font-size: 13px;">Logout</a>
            </div>
        </div>
        
        <div class="card">
            <div style="margin-bottom: 20px;">
                <a href="create.php" class="btn">Add New User</a> 
            </div>

            <form action="index.php" method="GET" class="search-form">
                <input type="text" name="search" placeholder="Search by name or email" value="<?= htmlspecialchars($search) ?>">
                <button type="submit">Search</button>
            </form>
            
            <?php if ($search != ''): ?>
                <a href="index.php" class="clear-link">Clear search filter</a>
            <?php endif; ?>

            <?php if (isset($_GET['msg'])): ?>
                <div class="welcome-badge" style="display:block; margin-top:10px;"><?= htmlspecialchars($_GET['msg']) ?></div>
            <?php endif; ?>

            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Photo</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Date Created</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if ($result && $result->num_rows > 0): ?>
                        <?php while ($row = $result->fetch_assoc()): ?>
                            <tr>
                                <td><?= htmlspecialchars($row['id']) ?></td>
                                <td>
                                    <?php if (!empty($row['profile_picture']) && $row['profile_picture'] != 'default.png' && file_exists('uploads/' . $row['profile_picture'])): ?>
                                        <img src="uploads/<?= htmlspecialchars($row['profile_picture']) ?>" width="40" height="40" style="border-radius:50%;">
                                    <?php else: ?>
                                        N/A
                                    <?php endif; ?>
                                </td>
                                <td><?= htmlspecialchars($row['name']) ?></td>
                                <td><?= htmlspecialchars($row['email']) ?></td>
                                <td><?= htmlspecialchars($row['created_at']) ?></td>
                                <td>
                                    <a href="edit.php?id=<?= $row['id'] ?>">Edit</a>
                                    <a href="delete.php?id=<?= $row['id'] ?>" onclick="return confirm('Are you sure?');">Delete</a>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr><td colspan="6" style="text-align: center;">No users found.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>