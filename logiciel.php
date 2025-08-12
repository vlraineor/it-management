<?php
$host = "localhost";
$username = "root";
$password  = "";
$database = "itnest";

// Connect to the database
$connection = mysqli_connect($host, $username, $password, $database);

if (!$connection) {
    die("Connexion échouée: " . mysqli_connect_error());
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nom = $_POST["nom_logiciel"];
    $statut = $_POST["statut_licence"];
    $date_installation = $_POST["date"];
    $date_exp = $_POST["date_exp"];

    $valid_statuts = ['valide', 'bientôt_expire', 'expire'];
    if (!in_array($statut, $valid_statuts)) {
        die("Statut de licence invalide.");
    }

    $insert = mysqli_prepare($connection, "
        INSERT INTO logiciel (nom_logiciel, statut_licence, date_installation, date_exp)
        VALUES (?, ?, ?, ?)
    ");

    if ($insert === false) {
        die("Erreur de préparation de la requête: " . mysqli_error($connection));
    }

    mysqli_stmt_bind_param($insert, "ssss", $nom, $statut, $date_installation, $date_exp);

    if (mysqli_stmt_execute($insert)) {
        echo "<script>alert('Logiciel ajouté avec succès.'); window.location.href = window.location.href;</script>";
    } else {
        echo "Erreur lors de l'insertion : " . mysqli_stmt_error($insert);
    }

    mysqli_stmt_close($insert);
    mysqli_close($connection);
}

?>



<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>GEST IT - Logiciels</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />
  <link rel="stylesheet" href="./logiciel.css" />
  <link rel="stylesheet" href="responsive.css" media="(max-width: 768px)">
</head>
<body>
  <aside>
    <h1>GEST IT</h1>
    <ul>
      <li><a href="dashboard.php" style="text-decoration: none;">
            <i class="fa fa-home" style="color: #007BFF;"></i> Dashboard</a>
          </li>
          <li class="active"><a href="equipement.php" style="text-decoration: none;"><i class="fa fa-desktop"style="color: #007BFF;"></i> Equipements</a></li>
          <li>
            <i class="fa fa-cubes"style="color: #007BFF;"></i> Logiciel
        </li>
          <li><a href="interventions.php" style="text-decoration: none;"><i class="fa fa-wrench"style="color: #007BFF;"></i> Interventions</a>
        </li>
        <li>
           <a href="repports.php"style="text-decoration: none;"><i class="fa fa-flag-checkered"style="color: #007BFF;"></i> Reports</a>
          </li>
          <li><a href="parametres.php"style="text-decoration: none;"><i class="fa fa-cog"style="color: #007BFF;"></i> Paramètres</a></li>
    </ul>
  </aside>

  <main>
    <header>
      <h2>Mes logiciels</h2>
      <div class="top-bar-right">
        <div class="search-box">
          <span>🔍</span>
          <input type="text" placeholder="RECHERCHER...">
        </div>
        <a style="color: rgba(15, 74, 235, 1);" href="index.php"> <i class="fa-solid fa-arrow-right-from-bracket"></i></a>
        <span style="cursor: pointer;">🔔</span>
        <span>FR</span>
        <a href="./mon compte.html" style="text-decoration: none;"><div style="border: 1px solid black;border-radius: 20px; font-size: 20px;"> <i class="fa fa-user"></i></div>
        </div></a>
      </div>
    </header>

    <!-- Bouton déplacé ici -->
    <button class="add-btn" onclick="openForm()" style="margin: 15px 0;">+ Ajouter</button>

    <!-- Modal Formulaire -->
    <div id="formModal" style="display:none; position: fixed; top: 0; left: 0; width: 100vw; height: 100vh; background: rgba(0,0,0,0.4); display: flex; justify-content: center; align-items: center;">
      <div style="background: white; padding: 20px; border-radius: 8px; width: 400px;">
        <h3>Ajouter un logiciel</h3>
     <form action="logiciel.php" method="POST">
        <input type="text" id="nom" name="nom_logiciel" placeholder="Nom" style="width: 100%; margin-bottom: 10px;" required><br>
        <input type="text" id="marque" name="statut_licence" placeholder="Statut licences" style="width: 100%; margin-bottom: 10px;" required><br>
        <input type="date" id="modele" name="date" placeholder="Date de mise en oeuvre" style="width: 100%; margin-bottom: 10px;" required><br>
        <input type="date" id="numero" name="date_exp" placeholder="Date d'expiration" style="width: 100%; margin-bottom: 10px;" required><br>
        <button type="submit">Ajouter</button>
        <button onclick="closeForm()">Annuler</button> 
      </form>
        
      </div>
    </div>

    <div class="status-cards">
      <div class="card">
        <h3>Statut mise à jour</h3>
        <div class="legend">
          <span class="green">Pas nécessaire</span>
          <span class="blue">Nécessaire</span>
          <span class="red">Dangereuse</span>
        </div>
      </div>
      <div class="card">
        <h3>Statut de licences</h3>
        <div class="legend">
          <span class="green">active</span>
          <span class="blue">renouvelée</span>
          <span class="red">expirée</span>
        </div>
      </div>
      <div class="card">
        <h3>Mise à jour récentes</h3>
      </div>
    </div>

    <table>
      <thead>
        <tr>
          <th>Nom logiciel</th>
          <th>Statut licences</th>
          <th>Date de mise en oeuvre</th>
          <th>Date d'expiration</th>
          <th>Actions</th>
        </tr>
      </thead>
      <tbody id="logiciel-body">
        <tbody id="logiciel-body">
<?php
$result = mysqli_query($connection, "SELECT * FROM logiciel");

while ($row = mysqli_fetch_assoc($result)) {
    echo "<tr>";
    echo "<td>" . htmlspecialchars($row['nom_logiciel']) . "</td>";
    echo "<td>" . htmlspecialchars($row['statut_licence']) . "</td>";
    echo "<td>" . htmlspecialchars($row['date_installation']) . "</td>";
    echo "<td>" . htmlspecialchars($row['date_exp']) . "</td>";
    echo "<td>
            <span style='cursor:pointer; margin-right:10px;' onclick='modifierLigne(this)'>✏️</span>
            <span style='cursor:pointer;' onclick='supprimerLigne(this)'>🗑️</span>
          </td>";
    echo "</tr>";
}
?>
</tbody>

      </tbody>
    </table>
  </main>

  <script>
    let ligneEnCours = null;

    function openForm() {
      document.getElementById("formModal").style.display = "flex";
    }

    function closeForm() {
      document.getElementById("formModal").style.display = "none";
      document.getElementById("nom").value = "";
      document.getElementById("marque").value = "";
      document.getElementById("modele").value = "";
      document.getElementById("numero").value = "";
      ligneEnCours = null;
      const btn = document.getElementById("btn-action");
      btn.textContent = "Ajouter";
      btn.onclick = ajouterLigne;
    }

    function ajouterLigne() {
      const nom = document.getElementById("nom").value;
      const marque = document.getElementById("marque").value;
      const modele = document.getElementById("modele").value;
      const numero = document.getElementById("numero").value;

      const table = document.getElementById("logiciel-body");
      const row = table.insertRow();

      row.innerHTML = `
        <td>${nom}</td>
        <td>${marque}</td>
        <td>${modele}</td>
        <td>${numero}</td>
        <td>
          <span style="cursor:pointer; margin-right:10px;" onclick="modifierLigne(this)">✏️</span>
          <span style="cursor:pointer;" onclick="supprimerLigne(this)">🗑️</span>
        </td>
      `;

      closeForm();
    }

    function modifierLigne(el) {
      ligneEnCours = el.parentNode.parentNode;
      document.getElementById("nom").value = ligneEnCours.cells[0].innerText;
      document.getElementById("marque").value = ligneEnCours.cells[1].innerText;
      document.getElementById("modele").value = ligneEnCours.cells[2].innerText;
      document.getElementById("numero").value = ligneEnCours.cells[3].innerText;

      openForm();

      const btn = document.getElementById("btn-action");
      btn.textContent = "Mettre à jour";
      btn.onclick = mettreAJourLigne;
    }

    function mettreAJourLigne() {
      if (ligneEnCours) {
        ligneEnCours.cells[0].innerText = document.getElementById("nom").value;
        ligneEnCours.cells[1].innerText = document.getElementById("marque").value;
        ligneEnCours.cells[2].innerText = document.getElementById("modele").value;
        ligneEnCours.cells[3].innerText = document.getElementById("numero").value;

        ligneEnCours = null;
        closeForm();
      }
    }

    function supprimerLigne(el) {
      if (confirm("Supprimer ce logiciel ?")) {
        el.parentNode.parentNode.remove();
      }
    }
  </script>
</body>
</html>
