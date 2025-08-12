<?php
$host= "localhost";
$username= "root";
$password="";
$database="itnest";
$connexion= mysqli_connect($host,$username,$password,$database);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>GEST IT – Paramètres</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />
  <link rel="stylesheet" href="parametres.css" />
</head>
<body>
   <div class="container">
    <!-- Sidebar -->
    <aside class="sidebar">
      <h2>GEST IT</h2>
      <ul>
        <li ><a href="dashboard.php"style="text-decoration: none; "  ><i style="color: #007BFF;" class="fa fa-home"></i> Dashboard</a></li> 
        <li><a href="equipement.php" style="text-decoration: none; "> <i style="color: #007BFF;" class="fa fa-desktop"></i> Equipements</a></li>
        <li><a href="logiciel.php"  style="text-decoration: none; "><i style="color: #007BFF;" class="fa fa-cubes"></i> Logiciel</a></li>
        <li><a href="interventions.php"  style="text-decoration: none;"><i style="color: #007BFF;" class="fa fa-wrench"></i> Interventions </a></li>
       <li><a href="repports.php"style="text-decoration: none;"><i style="color: #007BFF;" class="fa fa-flag-checkered"></i> Reports</a></li>
 
        <li class="active"><i style="color: #007BFF;" class="fa fa-cog"></i> Paramètres</li>
      </ul>
    </aside>

    <!-- Main Content -->
    <main class="main-content">
      <form method="POST" action="user.php">
      <div class="header">
        <h1>MES PARAMETRES</h1>
        
        <input type="text" placeholder="rechercher..." />
        <div class="header-icons">
          <a style="color: rgba(15, 74, 235, 1);" href="index.php"> <i class="fa-solid fa-arrow-right-from-bracket"></i></a>
          <div>🔔</div>
          <div>FR</div>
          <a href="./mon compte.html" style="text-decoration: none;">
            <div style="border: 1px solid black;border-radius: 20px; font-size: 20px;"> 
              <i class="fa fa-user"></i>
            </div>
          </a>
        </div>
      </div>
    </form>
  <div class="settings-container">
    <h2><i class="fas fa-sliders-h"></i> Paramètres</h2>

    <form class="settings-form">
      <div class="form-group">
        <label for="company">Nom de l'entreprise</label>
        <input type="text" id="company" placeholder="Ex : GEST IT Solutions" />
      </div>

      <div class="form-group">
        <label for="language">Langue</label>
        <select id="language">
          <option value="fr">Français</option>
          <option value="en">Anglais</option>
        </select>
      </div>

      <div class="form-group checkbox-group">
        <input type="checkbox" id="notifications" checked />
        <label for="notifications">Activer les notifications</label>
      </div>

</hr>

      <h3><i class="fas fa-users-cog"></i> Gestion des Utilisateurs</h3>
      <p><a style="color: rgba(36, 156, 236, 1); text-decoration:none;" href="user.php">create user</a></p>


  </script>
</body>
</html>
