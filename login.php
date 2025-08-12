<?php
session_start();

$host = "localhost";
$dbUser = "root";
$dbPass = "";
$dbName = "itnest";

// Connect to database
$connection = mysqli_connect($host, $dbUser, $dbPass, $dbName);
if (!$connection) {
    die("Database connection failed: " . mysqli_connect_error());
}

// Handle login form submission
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $username = trim($_POST["username"]);
    $password = $_POST["password"];

    // Prepare statement to fetch user
    $stmt = mysqli_prepare($connection, "SELECT * FROM users WHERE username = ?");
    mysqli_stmt_bind_param($stmt, "s", $username);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);

    if ($user = mysqli_fetch_assoc($result)) {
        // Verify hashed password
        if (password_verify($password, $user['password'])) {
            // Successful login: set session variables
            $_SESSION["id"] = $user["id"];
            $_SESSION["username"] = $user["username"];
            $_SESSION["role"] = $user["role"];
            header("Location: dashboard.php");
            exit();
        } else {
            // Incorrect password
            header("Location: index.php?error=" . urlencode("Mot de passe incorrect."));
            exit();
        }
    } else {
        // Email not found
        header("Location: index.php?error=" . urlencode("Utilisateur inexistant."));
        exit();
    }

    
}

mysqli_close($connection);
?>
