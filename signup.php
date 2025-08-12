<?php
session_start();

$host = "localhost";
$username = "root";
$password  = "";
$database = "itnest";
$connection = mysqli_connect($host, $username, $password, $database);

if (!$connection) {
    die("Échec de connexion : " . mysqli_connect_error());
}

$admin_id = isset($_SESSION["id"]) ? $_SESSION["id"] : null;

$check = mysqli_query($connection, "SELECT * FROM users WHERE role = 'admin' LIMIT 1");
$existing_admin = mysqli_fetch_assoc($check);


if ($existing_admin && (!isset($_SESSION["role"]) || $_SESSION["role"] !== "admin" || $_SESSION["id"] != $existing_admin['id'])) {
    header("Location: index.php?error=Admin already exists. Access denied.");
    exit();
}


if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["register"])) {
    $user = trim($_POST["username"]);
    $email = trim($_POST["email"]);
    $pass = password_hash($_POST["password"], PASSWORD_DEFAULT);

    $stmt = mysqli_prepare($connection, "INSERT INTO users (username, password, email, role) VALUES (?, ?, ?, 'admin')");
    mysqli_stmt_bind_param($stmt, "sss", $user, $pass, $email);

    if (mysqli_stmt_execute($stmt)) {
        header("Location: index.php?success=Admin registered. Please log in.");
        exit();
    } else {
        $error = "Échec de l'inscription : " . mysqli_stmt_error($stmt);
    }

    mysqli_stmt_close($stmt);
}

// Handle update
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["update"])) {
    $user = $_POST["username"];
    $email = $_POST["email"];
    $pass = password_hash($_POST["password"], PASSWORD_DEFAULT);

    $stmt = mysqli_prepare($connection, "UPDATE users SET username=?, email=?, password=? WHERE id=?");
    mysqli_stmt_bind_param($stmt, "sssi", $user, $email, $pass, $admin_id);

    if (mysqli_stmt_execute($stmt)) {
        header("Location: signup.php?success=Admin updated successfully");
        exit();
    } else {
        $error = "Update failed: " . mysqli_stmt_error($stmt);
    }
}

// Handle delete
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["delete"])) {
    mysqli_query($connection, "DELETE FROM users WHERE id = '$admin_id'");
    session_destroy();
    header("Location: index.php?success=Admin account deleted");
    exit();
}

mysqli_close($connection);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Admin Setup</title>
    <style>
        body {
            font-family: 'Segoe UI', sans-serif;
            background-color: #f4f4f4;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }
        .form-container {
            background: white;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
            width: 400px;
        }
        h2 {
            margin-bottom: 20px;
            text-align: center;
            color: #333;
        }
        input[type="text"], input[type="email"], input[type="password"] {
            width: 100%;
            padding: 12px;
            margin: 8px 0;
            border: 1px solid #ccc;
            border-radius: 6px;
        }
        button {
            width: 100%;
            padding: 12px;
            margin-top: 10px;
            background-color: #007bff;
            color: white;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            font-weight: bold;
        }
        button:hover {
            background-color: #0056b3;
        }
        .delete-btn {
            background-color: #dc3545;
        }
        .delete-btn:hover {
            background-color: #a71d2a;
        }
        .msg {
            color: red;
            text-align: center;
            margin-bottom: 10px;
        }
    </style>
</head>
<body>
    <div class="form-container">
        <?php if (isset($existing_admin) && $_SESSION["id"] == $existing_admin['id']) : ?>
            <h2>Setup your account</h2>
            <?php if (isset($_GET['success'])) echo "<p class='msg' style='color:green'>" . $_GET['success'] . "</p>"; ?>
            <?php if (isset($error)) echo "<p class='msg'>$error</p>"; ?>
            <form method="POST">
                <input type="text" name="username" value="<?= htmlspecialchars($existing_admin['username']) ?>" required>
                <input type="email" name="email" value="<?= htmlspecialchars($existing_admin['email']) ?>" required>
                <input type="password" name="password" placeholder="Nouveau mot de passe" required>
                <button type="submit" name="update">Update</button>
                <button type="submit" name="delete" class="delete-btn" onclick="return confirm('Êtes-vous sûr de vouloir supprimer ce compte ?')">Delete account</button>
            </form>
        <?php else: ?>
            <h2>Create an admin account</h2>
            <?php if (isset($error)) echo "<p class='msg'>$error</p>"; ?>
            <form method="POST">
                <input type="text" name="username" placeholder="Username" required>
                <input type="email" name="email" placeholder="Email" required>
                <input type="password" name="password" placeholder="password" required>
                <button type="submit" name="register">Register</button>
            </form>
        <?php endif; ?>
    </div>
</body>
</html>
