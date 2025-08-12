<?php
session_start();
$host = "localhost";
$dbUser = "root";
$dbPass = "";
$dbName = "itnest";

$connection = mysqli_connect($host, $dbUser, $dbPass, $dbName);
if (!$connection) {
    die("Database connection failed: " . mysqli_connect_error());
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
 
    $form_type = $_POST['form_type'] ?? '';
    if ($form_type === 'new_intervention') {
        $int_type = $_POST["int_type"] ?? null;
        $nom = $_POST["nom"] ?? null;
        $marque = $_POST["marque"] ?? null;
        $code = $_POST["code"] ?? null;
        $departement = $_POST["departement"] ?? null;

        $insertStmt = mysqli_prepare($connection, "
            INSERT INTO intervention (int_type, nom, marque, code, departement)
            VALUES (?, ?, ?, ?, ?)
        ");

        if ($insertStmt === false) {
            die("Prepare failed: " . mysqli_error($connection));
        }

        mysqli_stmt_bind_param($insertStmt, "sssss", $int_type, $nom, $marque, $code, $departement);

        if (mysqli_stmt_execute($insertStmt)) {
            echo "Intervention enregistrée avec succès";
        } else {
            echo "Erreur lors de l'insertion: " . mysqli_stmt_error($insertStmt);
        }

        mysqli_stmt_close($insertStmt);
    }
}
    
mysqli_close($connection);
?>