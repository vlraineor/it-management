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
  <title>Profil Utilisateur</title>
  <link href="https://fonts.googleapis.com/css2?family=Roboto&display=swap" rel="stylesheet" />
  <link rel="stylesheet" href="mon compte.css" />
</head>
<body>
   <div class="aside">
    <h1>GEST IT</h1>
    <ul>
    <li><a href="dashboard.php" style="text-decoration: none;">
            <i class="fa fa-home" style="color: #007BFF;"></i> Dashboard</a>
          </li>
          <li class="active"><a href="equipement.php" style="text-decoration: none; "><i class="fa fa-desktop"style="color: #007BFF;"></i> Equipements</a></li>
          <li>
            <a href="logiciel.php" style="text-decoration: none;"><i class="fa fa-cubes"style="color: #007BFF;"></i> Logiciel</a>
        </li>
          <li><a href="interventions.php" style="text-decoration: none; color:blanchedalmond;"><i class="fa fa-wrench"style="color: #007BFF;"></i> Interventions</a>
        </li>
        <li>
           <a href="repports.php"style=" text-decoration: none;"><i class="fa fa-flag-checkered"style="color: #007BFF;"></i> Reports</a>
          </li>
          <li>
          <a href="notification.php"style="text-decoration: none; color: blanchedalmond;"><i class="fa fa-bell"style="color: #007BFF;"></i> Notifications</a>
        </li>
          <li>
            <a href="parametres.php"style="text-decoration: none;"><i class="fa fa-cog"style="color: #007BFF;"></i> Paramètres</a></li>
    </ul>
  </div>
  <div class="profile-container">
    <h1>MON COMPTE</h1>
    <div class="profile-card">
      <div class="profile-header">
        <img src="anime.jpg" alt="Photo de profil" class="profile-img">
        <div class="profile-info">
          <h2>Jean Dupont</h2>
          <p>Technicien informatique</p>
          <p>Service : Informatique</p>
        </div>
        <button class="edit-button">✏️ Modifier</button>
      </div>
      <div class="profile-body">
        <h3>Informations</h3>
        <ul>
          <li><strong>Email :</strong> jean.dupont@entreprise.com</li>
          <li><strong>Téléphone :</strong> +237 699 00 00 00</li>
          <li><strong>Poste :</strong> IT Support</li>
          <li><strong>Date d’ajout :</strong> 12/03/2024</li>
        </ul>

        <h3>Équipements attribués</h3>
        <table>
          <thead>
            <tr>
              <th>Nom</th>
              <th>Type</th>
              <th>Numéro Série</th>
              <th>Date d'affectation</th>
            </tr>
          </thead>
          <tbody>
            <tr>
              <td>Lenovo ThinkPad</td>
              <td>Ordinateur portable</td>
              <td>SN123456789</td>
              <td>15/06/2024</td>
            </tr>
            <tr>
              <td>Samsung ML-2165</td>
              <td>Imprimante</td>
              <td>PRNT-88341</td>
              <td>01/07/2024</td>
            </tr>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</body>
</html>
