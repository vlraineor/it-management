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
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Mes Interventions</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />
  <link rel="stylesheet" href="./interventions.css">
  <link href='https://cdn.jsdelivr.net/npm/fullcalendar@6.1.10/main.min.css' rel='stylesheet' />
  <script src='https://cdn.jsdelivr.net/npm/fullcalendar@6.1.10/main.min.js'></script>
 
</head>
<body>
  <div class="container">
    <!-- Sidebar -->
    <aside class="sidebar">
      <h2>GEST IT</h2>
      <ul>
        <li><a href="./dashboard.php" style="text-decoration: none;"><i class="fa fa-home"></i> Dashboard</a></li>
        <li><a href="./equipement.php" style="text-decoration: none;"><i class="fa fa-desktop"></i> Equipements</a></li>
        <li><a href="./logiciel.php" style="text-decoration: none;"> <i class="fa fa-cubes"></i> Logiciel</a></li>
        <li class="active"><a href="interventions.php" style="text-decoration: none;"><i class="fa fa-wrench"></i> Interventions</a></li>
        <li><a href="./repports.php" style="text-decoration: none;"><i class="fa fa-flag-checkered"></i> Reports</a></li>
        <li><a href="./Parametres.php" style="text-decoration: none;"> <i class="fa fa-cog"></i>Paramètres</a> </li>
      </ul>
    </aside>

    <!-- Main Content -->
    <main class="main-content">
      <div class="header">
        <h1>MES INTERVENTIONS</h1>
        <input type="text" placeholder="rechercher..." />
        <div class="header-icons">
          <div>🔔</div>
          <div>FR</div>
          <a href="./mon compte.html" style="text-decoration: none;">
            <div style="border: 1px solid black;border-radius: 20px; font-size: 20px;"> 
              <i class="fa fa-user"></i>
            </div>
          </a>
        </div>
      </div>

      <!-- Button -->
      <button class="add-btn">TYPES D'INTERVENTIONS</button>

      <!-- Formulaire masqué -->
      <div class="intervention-form-popup" id="interventionForm">
        <h3>Nouvelle intervention</h3>
         <form id="formAjout" method="POST" action="add.php">
          <label>Type d'intervention</label>
          <select name="int_type" required>
            <option value="">-- Sélectionner --</option>
            <option value="Préventive">Préventive</option>
            <option value="Curative">Curative</option>
          </select>

          <label>Nom de l'équipement</label>
          <input type="text" name="nom" required>

          <label>Marque</label>
          <input type="text" name="marque" required>

          <label>Code CHC</label>
          <input type="text" name="code" required>

          <label>Département</label>
          <input type="text" name="departement" required>
          <button type="submit" name="save">Enregistrer</button>
          <button type="button" name="save" id="fermerForm">Annuler</button>
        </form>
      </div>

      <!-- Content -->
      <div class="content">
        <div class="interventions">
          <h4>Interventions</h4>
          <table id="tableInterventions" border="1" cellpadding="10" cellspacing="0" style="width: 100%; border-collapse: collapse;">
           <thead>
  <tr style="background-color: #1598ea; color: white;">
    <th>Type</th>
    <th>Équipement</th>
    <th>Marque</th>
    <th>Code CHC</th>
    <th>Département</th>
    <th>Actions</th>
  </tr>
</thead>
</form>

            </tbody>
          </table>
        </div>

        <!-- Planning -->
      <div class="planning">
          <h4>Mon planning</h4>
          <div class="calendar">
  <form id="calendarForm" method="POST" action="">
    <label for="technician">Technician Name:</label>
    <input type="text" id="technician" name="technician" required><br><br>

    <label for="startDate">Start Date:</label>
    <input type="date" id="startDate" name="start_date" required><br><br>

    <label for="endDate">End Date:</label>
    <input type="date" id="endDate" name="end_date" required><br><br>

    <button type="submit">Register Intervention</button>
  </form>

  <h3>Intervention Table</h3>
  <table id="interventionTable">
    <thead>
      <tr>
        <th>Technician</th>
        <th>Start Date</th>
        <th>End Date</th>
        <th>Time Recorded</th>
        <th>Action</th>
      </tr>
    </thead>
    <tbody>
     
    </tbody>
  </table>

<script src="interventions.js"></script>


</body>
</html>
