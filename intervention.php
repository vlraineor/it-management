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

    if ($form_type === 'calendar') {
        $technician = $_POST["technician"] ?? null;
        $start_date = $_POST["start_date"] ?? null; 
        $end_date = $_POST["end_date"] ?? null;

        $insertCal = mysqli_prepare($connection, "
            INSERT INTO calendar (technician, start_date, end_date)
            VALUES (?, ?, ?)
        ");

        if ($insertCal === false) {
            die("Prepare failed: " . mysqli_error($connection));
        }

        mysqli_stmt_bind_param($insertCal, "sss", $technician, $start_date, $end_date);

        if (mysqli_stmt_execute($insertCal)) {
            echo "Entrée calendrier enregistrée avec succès";
        } else {
            echo "Erreur lors de l'insertion du calendrier: " . mysqli_stmt_error($insertCal);
        }

        mysqli_stmt_close($insertCal);
    }

mysqli_close($connection);
?>
