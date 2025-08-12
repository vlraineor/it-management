
<?php
session_start();
$host = "localhost";
$dbUser = "root";
$dbPass = "";
$dbName = "itnest";
$connection = mysqli_connect($host, $dbUser, $dbPass, $dbName);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Login - IT Asset Management</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
    <link rel="stylesheet" href="responsive.css" media="(max-width: 768px)">
</head>
<body>

<br>
<fieldset style="width: 300px; text-align: center; margin: auto;">
    <?php if (isset($_GET['error'])): ?>
    <div style="color: red; font-weight: bold;">
        <?= htmlspecialchars($_GET['error']) ?>
    </div>
<?php endif; ?>

    <h2 style="font-family:Georgia, 'Times New Roman', Times, serif;">Please login</h2>
    <h3 style="font-size:14px;">IT Asset Management</h3>


    <form style="text-align: left;" action="login.php" method="POST">
        <label>Username:</label><br>
        <input style="width: 100%; height: 20px;" type="text" name="username" required><br><br>

        <label>Password:</label><br>
        <input style="width: 100%; height: 20px;" type="password" name="password"
      
        required><br><br>

        <button type="submit">Login</button>
    </form>

    <p><a style="color: rgb(6, 131, 153);" href="forgot.php">Forgot password?</a></p>
     
        <p>
          <a style="text-decoration:none; color:rgba(36, 156, 236, 1);" href="signup.php">Setup Admin Account</a>
        </p>


</fieldset>

<style>
    body {
        padding-top: 30px;
        background-image: url('background.jpg');
        background-size: cover;
        background-repeat: no-repeat;
        background-attachment: fixed;
    }

    fieldset {
        background-color: white;
        border-radius: 20px;
        box-shadow: 5px 5px 10px #333;
        padding-top: 50px;
    }

    input {
        outline: none;
        border: none;
        background-color: transparent;
        border-bottom: 1px solid #777;
    }

    button {
        width: 100%;
        padding: 5px;
        background-color: #068399;
        color: white;
        border: none;
        border-radius: 5px;
    }

    a {
        text-decoration: none;
    }
</style>
</body>
</html>
