<?php
session_start(); 

if (!isset($_SESSION['login']) || $_SESSION['user_role'] !== 'admin') {
    header("Location: login.php");
    exit();
}

require 'config.php';

$conn = mysqli_connect(db_server, db_user, db_password, db_dname);
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

if (isset($_GET['delete_id'])) {
    $deleteId = intval($_GET['delete_id']);
    $sql = "DELETE FROM users WHERE user_id = $deleteId";
    mysqli_query($conn, $sql);
    header("Location: manage_users.php"); 
    exit();
}

$editMode = false;
if (isset($_GET['edit_id'])) {
    $editId = intval($_GET['edit_id']);
    $sql = "SELECT username, email FROM users WHERE user_id = $editId";
    $result = mysqli_query($conn, $sql);

    if ($result && mysqli_num_rows($result) > 0) {
        $row = mysqli_fetch_assoc($result);
        $editUsername = $row['username'];
        $editEmail = $row['email'];
        $editMode = true; 
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_user'])) {
    $userId = intval($_POST['user_id']);
    $username = mysqli_real_escape_string($conn, trim($_POST['username']));
    $email = mysqli_real_escape_string($conn, trim($_POST['email']));

    $sql = "UPDATE users SET username = '$username', email = '$email' WHERE user_id = $userId";
    mysqli_query($conn, $sql);
    header("Location: manage_users.php");
    exit();
}

$sql = "SELECT user_id, username, email FROM users";
$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Users</title>
    <style>
        /* General Styles */
body {
    font-family: Arial, sans-serif;
    background-color: #f4f4f4;
    margin: 0;
    padding: 0;
    color: #333;
}

header {
    background-color: #333;
    color: #fff;
    text-align: center;
    padding: 20px;
}

h1 {
    margin: 0;
    font-size: 2em;
}

.container {
    width: 80%;
    max-width: 1000px;
    margin: 20px auto;
    padding: 20px;
    background-color: #fff;
    border-radius: 8px;
    box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
}

table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 20px;
}

table th, table td {
    padding: 12px;
    text-align: left;
    border-bottom: 1px solid #ddd;
}

table th {
    background-color: #333;
    color: white;
}

.action-buttons {
    display: flex;
    gap: 10px;
}

.edit-btn, .delete-btn {
    padding: 8px 16px;
    border-radius: 5px;
    text-decoration: none;
    color: white;
    font-weight: bold;
    text-align: center;
}

.edit-btn {
    background-color:#d4af37;
}

.delete-btn {
    background-color:#d4af37;
}

.edit-btn:hover {
    background-color: black;
}

.delete-btn:hover {
    background-color:black;
}

form.edit-form {
    background-color: #fafafa;
    padding: 20px;
    border-radius: 8px;
    box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
    margin-top: 20px;
}

form.edit-form label {
    display: block;
    margin-bottom: 8px;
    font-weight: bold;
}

form.edit-form input {
    width: 100%;
    padding: 10px;
    margin-bottom: 20px;
    border: 1px solid #ddd;
    border-radius: 5px;
    font-size: 1rem;
}

form.edit-form button {
    background-color: #d4af37;
    color: white;
    padding: 12px 20px;
    border: none;
    border-radius: 5px;
    cursor: pointer;
    font-size: 1rem;
}

form.edit-form button:hover {
    background-color: black;
}

.back-btn {
    margin-top: 20px;
    text-align: center;
}

.back-btn a {
    padding: 10px 20px;
    background-color: #d4af37;
    color: white;
    text-decoration: none;
    border-radius: 5px;
    font-size: 1rem;
}

.back-btn a:hover {
    background-color:black;
}

/* Responsive Design */
@media screen and (max-width: 768px) {
    .container {
        width: 90%;
        padding: 15px;
    }

    table th, table td {
        padding: 8px;
    }

    form.edit-form {
        padding: 15px;
    }

    form.edit-form input {
        padding: 8px;
    }

    form.edit-form button {
        padding: 10px 15px;
    }
}

        </style>
</head>
<body>
    <header>
        <h1>Manage Users</h1>
    </header>
    <div class="container">
        <h1>User Accounts</h1>
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Username</th>
                    <th>Email</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if (mysqli_num_rows($result) > 0): ?>
                    <?php while ($row = mysqli_fetch_assoc($result)): ?>
                        <tr>
                            <td><?= htmlspecialchars($row['user_id']) ?></td>
                            <td><?= htmlspecialchars($row['username']) ?></td>
                            <td><?= htmlspecialchars($row['email']) ?></td>
                            <td class="action-buttons">
                                <a href="?edit_id=<?= $row['user_id'] ?>" class="edit-btn">Edit</a>
                                <a href="?delete_id=<?= $row['user_id'] ?>" class="delete-btn" onclick="return confirm('Are you sure you want to delete this user?')">Delete</a>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="5" style="text-align: center;">No users found.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>

        <?php if ($editMode): ?>
            <form class="edit-form" method="POST">
                <h2>Edit User</h2>
                <input type="hidden" name="user_id" value="<?= $editId ?>">
                <label for="username">Username:</label>
                <input type="text" id="username" name="username" value="<?= htmlspecialchars($editUsername) ?>" required>
                <label for="email">Email:</label>
                <input type="email" id="email" name="email" value="<?= htmlspecialchars($editEmail) ?>" required>
                <button type="submit" name="update_user">Update User</button>
            </form>
        <?php endif; ?>

        <div class="back-btn">
            <a href="admin.php">Back to Dashboard</a>
        </div>
    </div>
</body>
</html>

<?php
mysqli_close($conn); 
?>
