<?php
$host = "localhost";
$username = "root";
$password  = "";
$database = "itnest";

$connection = mysqli_connect($host, $username, $password, $database);

if (!$connection) {
    die("Connexion échouée: " . mysqli_connect_error());
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nom = $_POST["nom"];
    $marque = $_POST["marque"];
    $modele = $_POST["modele"];
    $numero = $_POST["numero_de_serie"];
    $statut = $_POST["statut"];
    $departement = $_POST["departement"];
    $date = $_POST["date"];
    $action = $_POST["action"];

    // Validate statut
    $valid_statuts = ['utilisation', 'store', 'rebut'];
    if (!in_array($statut, $valid_statuts)) {
        die("Statut invalide.");
    }

    
    $checkStmt = mysqli_prepare($connection, "SELECT id FROM equipement WHERE numero_de_serie = ?");
    mysqli_stmt_bind_param($checkStmt, "s", $numero);
    mysqli_stmt_execute($checkStmt);
    mysqli_stmt_store_result($checkStmt);

    if (mysqli_stmt_num_rows($checkStmt) > 0) {
        echo "Équipement déjà enregistré.";
    } else {
        // Insert new equipment
        $insertStmt = mysqli_prepare($connection, "
            INSERT INTO equipement (nom, marque, modele, numero_de_serie, statut, departement, date, action) 
            VALUES (?, ?, ?, ?, ?, ?, ?, ?)
        ");
        mysqli_stmt_bind_param($insertStmt, "ssssssss", $nom, $marque, $modele, $numero, $statut, $departement, $date, $action);
        if (mysqli_stmt_execute($insertStmt)) {
            echo "<script>alert('Équipement ajouté avec succès.'); window.location.href = 'equipement.php';</script>";
        } else {
            echo "Erreur lors de l'insertion: " . mysqli_error($connection);
        }
    }

    mysqli_stmt_close($checkStmt);
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>GEST IT - Équipements</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />
  <link href="https://fonts.googleapis.com/css2?family=Roboto&display=swap" rel="stylesheet"/>
  <link rel="stylesheet" href="./equipement.css"/>
  <link rel="stylesheet" href="responsive.css" media="(max-width: 768px)">
</head>
<body>
  <div class="app">
    <!-- Sidebar -->
    <aside class="sidebar">
      <h1 class="logo">GEST IT</h1>
      <nav>
        <ul>
          <li>
            <a href="dashboard.php" style="text-decoration: none; color:white">
           <i class="fa fa-home" style="color: #007BFF;"></i> Dashboard</a>
          </li>
          <li class="active"><i class="fa fa-desktop"style="color: #007BFF;"></i> Equipements</li>
          <li>
            <a href="logiciel.php" style="text-decoration: none;"><i class="fa fa-cubes"style="color: #007BFF;"></i> Logiciel</a>
        </li>
          <li><a href="interventions.php" style="text-decoration: none;"><i class="fa fa-wrench"style="color: #007BFF;"></i> Interventions</a>
        </li>
        <li>
           <a href="repports.php"style="text-decoration: none; "><i class="fa fa-flag-checkered"style="color: #007BFF;"></i> Reports</a>
          </li>
          <li>
            <a href="parametres.php"style="text-decoration: none;"><i class="fa fa-cog"style="color: #007BFF;"></i> Paramètres</a></li>
        </ul>
      </nav> 
    </aside>

    <!-- Main Content -->
    <main class="main-content">
      <header class="top-bar">
        <h2>EQUIPEMENTS</h2>
        <div class="icons">
          <input type="text" placeholder="🔍 Rechercher..." />
          <a style="color: rgba(15, 74, 235, 1);" href="index.php"> <i class="fa-solid fa-arrow-right-from-bracket"></i></a>
          <span>FR</span>
          <p style="font-size: 20px; cursor: pointer;">🔔</p>
          <a href="./mon compte.html" style="text-decoration: none;">
            <p style="font-size: 20px; cursor: pointer; border: 1px solid black; padding: 5px; border-radius: 20px;"> <i class="fa fa-user"></i></p>
          </a>
        </div>
      </header>

      <section class="icons-bar">
        <button style="background-image: url('R\ \(3\).jpeg'); background-size: cover; background-position: center; background-repeat: no-repeat; height:70px;"></button>
        <button style="background-image: url('R\ \(2\).jpeg'); background-size: cover; background-position: center; background-repeat: no-repeat; height: 70px;"></button>
        <button style="background-image: url('R\ \(1\).jpeg'); background-size: cover; background-position: center; background-repeat: no-repeat; height: 70px;"></button>
        <button style="background-image: url('OIP\ \(11\).jpeg'); background-size: cover; background-position: center; background-repeat: no-repeat; height: 70px;"></button>
        <button style="background-image: url('OIP\ \(10\).jpeg'); background-size: cover; background-position: center; background-repeat: no-repeat; height: 70px;"></button>
        <button style="background-image: url('pngtree-television-icon-isolated-png-image_5260449.jpg'); background-size: cover; background-position: center; background-repeat: no-repeat; height: 70px;"></button>
        <button style="background-image: url('camera-for-assistance-R7H06B.jpg'); background-size: cover; background-position: center; background-repeat: no-repeat; height: 70px;"></button>
      </section>

      <button class="add-btn" onclick="openForm()">+ Ajouter</button>

      <!-- Modal Form -->
      <div id="formModal" style="display:none; position: fixed; top: 0; left: 0; width: 100vw; height: 100vh; background: rgba(0,0,0,0.4); display: flex; justify-content: center; align-items: center;">
        <div style="background: white; padding: 20px; border-radius: 8px; width: 400px;">
          <h3>Ajouter un équipement</h3>
          <form action="equipement.php" method="POST">
          <input type="text" name="nom" placeholder="Nom" style="width: 100%; margin-bottom: 10px;" required><br>
          <input type="text" name="marque" placeholder="Marque" style="width: 100%; margin-bottom: 10px;" required><br>
          <input type="text" name="modele" placeholder="Modèle" style="width: 100%; margin-bottom: 10px;" required><br>
          <input type="text" name="numero_de_serie" placeholder="Numéro de série" style="width: 100%; margin-bottom: 10px;" required><br>
          <input type="radio" name="statut" value="utilisation" required>utilisation
          <input type="radio" name="statut" value="store" required>store
          <input type="radio" name="statut" value="rebut" required>rebut
          <input type="text" name="departement" placeholder="Département" style="width: 100%; margin-bottom: 10px;" required><br>
          <input type="date" name="date" placeholder="Date d'ajout" style="width: 100%; margin-bottom: 10px;" required><br>
          <input type="text" name="action" placeholder="Code CHC" style="width: 100%; margin-bottom: 10px;"><br>
          <button id="btn-action"  type="submit" onclick="ajouterLigne()">Ajouter</button>
          <button type="button" onclick="closeForm()">Annuler</button>
          </form>
        
        </div>
      </div>

      <table class="equipment-table">
        <thead>
          <tr>
            <th>Nom</th>
            <th>Marque</th>
            <th>Modèle</th>
            <th>Numero de série</th>
            <th>Statut</th>
            <th>Départements</th>
            <th>DATE</th>
            <th>Code CHC</th>
          </tr>
        </thead>
        <tbody id="equipement-body">
  <?php
    $equipements = mysqli_query($connection, "SELECT * FROM equipement");
    while ($eq = mysqli_fetch_assoc($equipements)) {
      echo "<tr>";
      echo "<td>" . htmlspecialchars($eq['nom']) . "</td>";
      echo "<td>" . htmlspecialchars($eq['marque']) . "</td>";
      echo "<td>" . htmlspecialchars($eq['modele']) . "</td>";
      echo "<td>" . htmlspecialchars($eq['numero_de_serie']) . "</td>";
      echo "<td>" . htmlspecialchars($eq['statut']) . "</td>";
      echo "<td>" . htmlspecialchars($eq['departement']) . "</td>";
      echo "<td>" . htmlspecialchars($eq['date']) . "</td>";
      echo "<td>" . htmlspecialchars($eq['action']) . "</td>";
      echo "</tr>";
    }
  ?>
</tbody>
      </table>
    </main>
  </div>

  <script src="index.js"></script>
</body>
</html>
