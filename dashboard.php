<?php
session_start();

if (!isset($_SESSION["id"])) {
    header("Location: index.php");
    exit;
}

echo "<div id=message><h2>Welcome, " . $_SESSION["username"] . "!</h2></div>";
echo "<p>You are logged in as <strong>" . $_SESSION["role"] . "</strong></p>";?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport">
  <title>GEST IT Dashboard</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
  <link rel="stylesheet" href="./dashboard.css">
  <style>
    .graphe canvas,
    .bar-graphe canvas {
      width: 100% !important;
      height: 180px !important;
    }
  </style>
</head>
<body>
  <div class="aside">
    <h1>GEST IT</h1>
    <ul>
      <li>
      <i class="fa fa-home" style="color: #007BFF;"></i> Dashboard</a>
          </li>
          <li class="active">
            <a href="equipement.php" style="text-decoration: none;"><i class="fa fa-desktop"style="color: #007BFF;"></i> Equipements</a></li>
          <li>
            <a href="logiciel.php" style="text-decoration: none;"><i class="fa fa-cubes"style="color: #007BFF;"></i> Logiciel</a>
        </li>
          <li><a href="interventions.php" style="text-decoration: none; "><i class="fa fa-wrench"style="color: #007BFF;"></i> Interventions</a>
        </li>
        <li>
           <a href="repports.php"style="text-decoration: none;"><i class="fa fa-flag-checkered"style="color: #007BFF;"></i> Reports</a>
          </li>
          <li>
            <a href="parametres.php"style="text-decoration: none;"><i class="fa fa-cog"style="color: #007BFF;"></i> Paramètres</a></li>
    </ul>
  </div>

  <div class="main">
    <div class="topbar">
      <h2>DASHBOARD</h2>
      <div class="search">
        <input type="text" placeholder="rechercher...">
      </div>
      <div class="header-icons">
        <a style="color: rgba(15, 74, 235, 1);" href="index.php"> <i class="fa-solid fa-arrow-right-from-bracket"></i></a>
        🔔 FR <a href="./mon compte.html" style="text-decoration: none;"><div style="border: 1px solid black;border-radius: 20px; font-size: 20px;"> <i class="fa fa-user"></i>
      </div>
        </div></a>
    </div>

    <div class="cards">
      <div class="card"><strong>150</strong><br>Équipements</div>
      <div class="card"><strong>08</strong><br>Équipements en panne</div>
      <div class="card"><strong>03</strong><br>Équipements en maintenance</div>
      <div class="card"><strong>02</strong><br>Alertes</div>
    </div>

    <div class="sections">
      <div class="section">
        <h3>ETAT GLOBAL DU PARC</h3>
        <div class="graphe">
          <canvas id="etatGlobalChart"></canvas>
        </div>
      </div>

      <div class="section">
        <h3>LICENCES EXPIRES</h3>
        <table>
          <tr><th>LOGICIEL</th><th>DATE D'EXPIRATION</th></tr>
          <tr><td>Microsoft Office</td><td>12/06/2026</td></tr>
          <tr><td>Opéra Mini</td><td>01/02/2026</td></tr>
        </table>
      </div>

      <div class="section">
        <h3>RÉPARATIONS PAR MOIS</h3>
        <div class="bar-graphe">
          <canvas id="reparationsChart"></canvas>
        </div>
      </div>

      <div class="section">
        <h3>ÉQUIPEMENTS EN PANNE</h3>
        <table>
          <tr><th>NOM</th><th>UTILISATEUR</th><th>EMPLACEMENT</th></tr>
          <tr><td>PC601</td><td>LAURRAINE</td><td>BUREAU IT</td></tr>
          <tr><td>SWICHT</td><td>IT</td><td>BUREAU IT</td></tr>
        </table>
      </div>
    </div>
  </div>

  <button onclick="showNotification('Licence expirée sur HP-231', 'warning')">Simuler une alerte</button>

  <div id="notification-container"></div>

  <!-- Chart.js CDN -->
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

  <script>
    const etatGlobalChart = new Chart(document.getElementById('etatGlobalChart').getContext('2d'), {
      type: 'line',
      data: {
        labels: ['Jan', 'Fév', 'Mars', 'Avr', 'Mai', 'Juin', 'Juil'],
        datasets: [
          {
            label: 'En service',
            data: [20, 45, 80, 130, 170, 160, 150],
            borderColor: 'black',
            tension: 0.4,
            fill: false
          },
          {
            label: 'En panne',
            data: [5, 10, 50, 150, 120, 90, 80],
            borderColor: 'red',
            tension: 0.4,
            fill: false
          },
          {
            label: 'En maintenance',
            data: [2, 5, 15, 25, 35, 30, 28],
            borderColor: 'orange',
            tension: 0.4,
            fill: false
          }
        ]
      },
      options: {
        animation: {
          duration: 1500,
          easing: 'easeInOutQuart'
        },
        plugins: {
          legend: {
            display: true,
            labels: {
              boxWidth: 10,
              font: { size: 10 }
            }
          }
        },
        scales: {
          y: {
            beginAtZero: true,
            ticks: { font: { size: 10 } }
          },
          x: {
            ticks: { font: { size: 10 } }
          }
        }
      }
    });

    const reparations_Chart = new Chart(document.getElementById('reparationsChart').getContext('2d'), {
      type: 'bar',
      data: {
        labels: ['Jan', 'Fév', 'Mars', 'Avr', 'Mai', 'Juin', 'Juil'],
        datasets: [{
          label: 'Réparations',
          data: [20, 40, 60, 120, 180, 300, 200],
          backgroundColor: 'rgba(0, 123, 255, 0.7)'
        }]
      },
      options: {
        animation: {
          duration: 1500,
          easing: 'easeOutBounce'
        },
        plugins: {
          legend: {
            display: false
          }
        },
        scales: {
          y: {
            beginAtZero: true,
            ticks: { font: { size: 10 } }
          },
          x: {
            ticks: { font: { size: 10 } }
          }
        }
      }
    });
  </script>
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
  const labels = ['Jan', 'Fév', 'Mars', 'Avr', 'Mai', 'Juin', 'Juil'];

  // ETAT GLOBAL DU PARC
  const etatGlobalCtx = document.getElementById('etatGlobalChart').getContext('2d');
  const etat_GlobalChart = new Chart(etatGlobalCtx, {
    type: 'line',
    data: {
      labels,
      datasets: [
        {
          label: 'En service',
          data: [],
          borderColor: 'black',
          tension: 0.4,
          fill: false
        },
        {
          label: 'En panne',
          data: [],
          borderColor: 'red',
          tension: 0.4,
          fill: false
        },
        {
          label: 'En maintenance',
          data: [],
          borderColor: 'orange',
          tension: 0.4,
          fill: false
        }
      ]
    },
    options: {
      animation: false,
      responsive: true,
      plugins: {
        legend: {
          labels: {
            boxWidth: 10,
            font: { size: 10 }
          }
        }
      },
      scales: {
        y: {
          beginAtZero: true,
          ticks: { font: { size: 10 } }
        },
        x: {
          ticks: { font: { size: 10 } }
        }
      }
    }
  });

  // RÉPARATIONS PAR MOIS
  const reparationsCtx = document.getElementById('reparationsChart').getContext('2d');
  const reparationsChart = new Chart(reparationsCtx, {
    type: 'bar',
    data: {
      labels,
      datasets: [{
        label: 'Réparations',
        data: [],
        backgroundColor: 'rgba(0, 123, 255, 0.7)'
      }]
    },
    options: {
      animation: false,
      responsive: true,
      plugins: {
        legend: { display: false }
      },
      scales: {
        y: {
          beginAtZero: true,
          ticks: { font: { size: 10 } }
        },
        x: {
          ticks: { font: { size: 10 } }
        }
      }
    }
  });

  // Fonction pour générer des données aléatoires simulées
  function getRandomData(length, min, max) {
    return Array.from({ length }, () => Math.floor(Math.random() * (max - min + 1)) + min);
  }

  // Mettre à jour les données chaque 3 secondes
  function updateCharts() {
    const newService = getRandomData(labels.length, 100, 200);
    const newPanne = getRandomData(labels.length, 0, 50);
    const newMaint = getRandomData(labels.length, 5, 30);
    const newReparations = getRandomData(labels.length, 10, 300);

    etatGlobalChart.data.datasets[0].data = newService;
    etatGlobalChart.data.datasets[1].data = newPanne;
    etatGlobalChart.data.datasets[2].data = newMaint;
    etatGlobalChart.update();

    reparationsChart.data.datasets[0].data = newReparations;
    reparationsChart.update();
  }

  // Démarrage des données et boucle d’animation
  updateCharts();
  setInterval(updateCharts, 3000); // met à jour toutes les 3 secondes
</script>

</body>
</html>