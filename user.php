<?php
session_start();
$conn = mysqli_connect("localhost", "root", "", "itnest");

if (!isset($_SESSION["id"]) || $_SESSION["role"] !== "admin") {
    die("Access denied.");
}

$message = '';
$action = $_GET['action'] ?? '';
$id = $_GET['id'] ?? '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = htmlspecialchars($_POST['username']);
    $email = htmlspecialchars($_POST['email']);
    $role = $_POST['role'];
    $password = $_POST['password'] ?? '';

    if (isset($_POST['update'])) {
        $uid = (int)$_POST['id'];
        $query = "UPDATE users SET username='$username', email='$email', role='$role' WHERE id=$uid";
        mysqli_query($conn, $query);
        $message = "User updated.";
    } else {
        $hashed = password_hash($password, PASSWORD_DEFAULT);
        $query = "INSERT INTO users (username, email, password, role) VALUES ('$username', '$email', '$hashed', '$role')";
        mysqli_query($conn, $query);
        $message = "User added.";
    }
}

if ($action === 'delete' && $id) {
    mysqli_query($conn, "DELETE FROM users WHERE id = " . (int)$id);
    $message = "User deleted.";
}

if ($action === 'edit' && $id) {
    $result = mysqli_query($conn, "SELECT * FROM users WHERE id = " . (int)$id);
    $user = mysqli_fetch_assoc($result);
}
?>

<!DOCTYPE html>
<html>
<head><title>User Management</title> </head>
<body><a style="color: blue; text-decoration: none; font-size: 20px;" href="parametres.php">↩BACK</a>
    
    <p><?= $message ?></p>
    
    <form method="post">
        <?php if ($action === 'edit'): ?>
            <input type="hidden" name="id" value="<?= $user['id'] ?>">
        <?php endif; ?>

      <div style="max-width: 700px; margin: 40px auto; background: white; padding: 30px; border-radius: 10px; box-shadow: 0 0 15px rgba(0,0,0,0.25);">
    
    <h3 style="text-align:center;">User Management</h3>

    <form method="post" action="">
        <label>Username:</label><br>
        <input type="text" name="username" value="<?= $user['username'] ?? '' ?>" required style="width: 100%; padding: 8px; margin-bottom: 10px;"><br>

        <label>Email:</label><br>
        <input type="email" name="email" value="<?= $user['email'] ?? '' ?>" required style="width: 100%; padding: 8px; margin-bottom: 10px;"><br>

        <label>Role:</label><br>
        <select name="role" style="width: 100%; padding: 8px; margin-bottom: 10px;">
            <option value="admin" <?= (isset($user['role']) && $user['role'] === 'admin') ? 'selected' : '' ?>>Admin</option>
            <option value="technician" <?= (isset($user['role']) && $user['role'] === 'technician') ? 'selected' : '' ?>>Technician</option>
        </select><br>

        <?php if ($action !== 'edit'): ?>
            <label>Password:</label><br>
            <input type="password" name="password" required style="width: 100%; padding: 8px; margin-bottom: 10px;"><br>
        <?php endif; ?>

        <button type="submit" name="<?= $action === 'edit' ? 'update' : 'create' ?>" style="padding: 10px 20px; background-color: #007BFF; color: white; border: none; border-radius: 5px;">
            <?= $action === 'edit' ? 'Update' : 'Add' ?>
        </button>
    </form>

    <hr style="margin: 30px 0;">

    <h3 style="text-align:center;">All Users</h3>

    <table border="1" cellpadding="8" cellspacing="0" style="width:100%; border-collapse: collapse; text-align:center;">
        <tr style="background-color: #f2f2f2;">
            <th>ID</th>
            <th>Username</th>
            <th>Email</th>
            <th>Role</th>
            <th>Actions</th>
        </tr>
        <?php
        $result = mysqli_query($conn, "SELECT * FROM users");
        while ($row = mysqli_fetch_assoc($result)):
        ?>
        <tr>
            <td><?= $row['id'] ?></td>
            <td><?= $row['username'] ?></td>
            <td><?= $row['email'] ?></td>
            <td><?= $row['role'] ?></td>
            <td>
                <a href="user.php?action=edit&id=<?= $row['id'] ?>">Edit</a> |
                <a href="user.php?action=delete&id=<?= $row['id'] ?>" onclick="return confirm('Delete user?')">Delete</a>
            </td>
        </tr>
        <?php endwhile; ?>
    </table>
</div>

<style>
    body {
        background-image: url('ye.jpg');
        background-repeat: no-repeat;
        background-size: cover;
        background-attachment: fixed;
        margin: 0;
        font-family: Arial, sans-serif;
    }

    a {
        color: #007BFF;
        text-decoration: none;
    }

    a:hover {
        text-decoration: underline;
    }
</style>
</body>
</html>
