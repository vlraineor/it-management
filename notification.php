<?php
$host = "localhost";
$username = "root";
$password = "";
$database = "itnest";
$connexion = mysqli_connect($host, $username, $password, $database);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport">
  <title>GEST IT Dashboard</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />
  <link rel="stylesheet" href="./notification.css">
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body>
  <div class="aside">
    <h1>GEST IT</h1>
    <ul>
      <li><a href="dashboard.php" style="text-decoration: none;" ><i style="color: #007BFF;" class="fa fa-home"></i> Dashboard</a></li>
          </li>
          <li class="active"><a href="equipement.php" style="text-decoration: none;"><i class="fa fa-desktop"style="color: #007BFF;"></i> Equipements</a></li>
          <li>
            <a href="logiciel.php" style="text-decoration: none;"><i class="fa fa-cubes"style="color: #007BFF;"></i> Logiciel</a>
        </li>
          <li><a href="interventions.php" style="text-decoration: none;"><i class="fa fa-wrench"style="color: #007BFF;"></i> Interventions</a>
        </li>
        <li>
           <a href="repports.php"style="text-decoration: none;"><i class="fa fa-flag-checkered"style="color: #007BFF;"></i> Reports</a>
          </li>
          <li>
          <i class="fa fa-bell"style="color: #007BFF;"></i> Notifications
        </li>
          <li>
            <a href="parametres.php"style="text-decoration: none;"><i class="fa fa-cog"style="color: #007BFF;"></i> Paramètres</a></li>
    </ul>
  </div>
  <div class="main">
    <div class="topbar">
      <h2>NOTIFICATIONS</h2>
      <div class="search">
        <input type="text" placeholder="rechercher...">
      </div>
      <div class="header-icons">
        <a style="color: rgba(15, 74, 235, 1);" href="index.php"> <i class="fa-solid fa-arrow-right-from-bracket"></i></a>
        🔔  FR  <a href="./mon compte.html" style="text-decoration: none;"><div style="border: 1px solid black;border-radius: 20px; font-size: 20px;"> <i class="fa fa-user"></i></div>
        </div></a>
    </div>
  
<link rel="stylesheet" href="./a.css">
<div class="card-notif">
  <h2 class="title">Notifications</h2>
  <form class="form-section">
    <div class="form-item">
      <span>📩 Recevoir un e-mail à chaque nouveau ticket</span>
      <input type="checkbox" checked />
    </div>
    <div class="form-item">
      <span>📊 Résumé hebdomadaire de l’état du parc</span>
      <input type="checkbox" />
    </div>
    <div class="form-item">
      <span>🔄 Notification des mises à jour système</span>
      <input type="checkbox" />
    </div>
    <div class="form-item">
      <span>🛠️ Entretien prévu des équipements</span>
      <input type="checkbox" checked />
    </div>
    <div class="form-actions">
      <button type="submit" class="btn-blue">Enregistrer</button>
    </div>
  </form>
</div>
