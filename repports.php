<?php
$connection = mysqli_connect("localhost", "root", "", "itnest");
if (!$connection) { die("DB connection failed"); }

$result = mysqli_query($connection, "SELECT * FROM intervention ORDER BY start_date DESC");
?>

<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport">
  <title>GEST IT Dashboard</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />
  <link rel="stylesheet" href="./repports.css">
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body>
  <div class="aside">
    <h1>GEST IT</h1>
    <ul>
      <li><a href="dashboard.php" style="text-decoration: none;" ><i class="fa fa-home" style="color: #007BFF;"></i> Dashboard</a></li>
          </li>
          <li class="active"><a href="equipement.php"style="text-decoration: none;"><i class="fa fa-desktop"style="color: #007BFF;"></i> Equipements</a></li>
          <li>
            <a href="logiciel.php" style="text-decoration: none;"><i class="fa fa-cubes"style="color: #007BFF;"></i> Logiciel</a>
        </li>
          <li><a href="interventions.php" style="text-decoration: none;"><i class="fa fa-wrench"style="color: #007BFF;"></i> Interventions</a>
        </li>
        <li>
           <i class="fa fa-flag-checkered"style="color: #007BFF;"></i> Reports
          </li>
          <li>
          <a href="notification.php"style="text-decoration: none; "><i class="fa fa-bell"style="color: #007BFF;"></i> Notifications</a>
        </li>
    </ul>
  </div>
  <div class="main">
    <div class="topbar">
      <h2>REPORTS</h2>
      <div class="search">
        <input type="text" placeholder="rechercher...">
      </div>
      <div class="header-icons">
        🔔  FR <a href="./mon compte.html" style="text-decoration: none;"><div style="border: 1px solid black;border-radius: 20px; font-size: 20px;"> <i class="fa fa-user"></i></div>
        </div></a>
    </div>
  
<div class="card-report">
  <h2 class="title">Rapports & Exportations</h2>
  <form method="POST" action="intervention.php" class="form-section">
    <div class="form-item">
      <label for="type-rapport">📋 Type de rapport</label>
      <select id="type-rapport" class="input">
        <option>État du parc</option>
        <option>Tickets de réparation</option>
        <option>Interventions par technicien</option>
        <option>Stocks consommables</option>
      </select>
    </div>

    <div class="form-item">
      <label for="periode">🗓️ Période</label>
      <input type="month" id="periode" class="input" />
    </div>

    <div class="form-item">
      <label for="format">💾 Format</label>
      <select id="format" class="input">
        <option>PDF</option>
        <option>Excel (.xlsx)</option>
        <option>CSV</option>
      </select>
    </div>

    <div class="form-actions">
      <button type="submit" class="btn-blue">Générer le rapport</button>
    </div>
  </form>
</div>
