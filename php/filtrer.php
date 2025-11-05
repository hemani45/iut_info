<?php
require_once '../config/db.php';

$filiere = $_POST['filiere'];
$niveau = $_POST['niveau'];

$filiere_id = $conn->query("SELECT id FROM filieres WHERE nom_filiere = '$filiere'")->fetchColumn();
$niveau_id = $conn->query("SELECT id FROM niveaux WHERE nom_niveau = '$niveau'")->fetchColumn();

$sql = "SELECT p.*, u.nom AS nom_prof
        FROM publications p
        JOIN users u ON p.auteur_id = u.id
        WHERE p.filiere_id = ? AND p.niveau_id = ?
        ORDER BY p.date_publication DESC";
$stmt = $conn->prepare($sql);
$stmt->execute([$filiere_id, $niveau_id]);

$publications = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Résultats Étudiant</title>
  <link href="https://fonts.googleapis.com/css2?family=Quicksand:wght@400;600&display=swap" rel="stylesheet">
  <style>
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
      font-family: 'Quicksand', sans-serif;
    }

    body {
      height: 100vh;
      background: url('../accueil.jpg') no-repeat center center/cover;
      display: flex;
      position: relative;
      color: #fff;
    }

    .overlay {
      position: absolute;
      top: 0; left: 0;
      width: 100%; height: 100%;
      background-color: rgba(0,0,0,0.6);
      z-index: 0;
    }

    .sidebar {
      width: 250px;
      background: rgba(255,255,255,0.1);
      backdrop-filter: blur(10px);
      padding: 30px 20px;
      z-index: 1;
      display: flex;
      flex-direction: column;
      gap: 20px;
    }

    .sidebar button {
      background-color: #fca311;
      border: none;
      padding: 12px;
      border-radius: 25px;
      color: white;
      font-size: 1rem;
      cursor: pointer;
      transition: background 0.3s ease;
    }

    .sidebar button:hover {
      background-color: #ffb703;
    }

    .main-content {
      flex: 1;
      padding: 40px;
      z-index: 1;
      overflow-y: auto;
    }

    .main-content h2 {
      color: #fca311;
      margin-bottom: 20px;
      text-transform: uppercase;
    }

    .info-item {
      margin-bottom: 30px;
      padding: 20px;
      background-color: rgba(255,255,255,0.15);
      border-radius: 10px;
    }

    .info-item h3 {
      color: #ffb703;
      margin-bottom: 10px;
    }

    .info-item p {
      margin: 5px 0;
    }

    .info-item a {
      color: #fca311;
      text-decoration: underline;
      font-weight: bold;
    }

    footer {
      position: absolute;
      bottom: 10px;
      font-size: 0.85rem;
      color: #ccc;
      text-align: center;
      width: 100%;
      z-index: 1;
    }
  </style>
</head>
<body>
  <div class="overlay"></div>

  <div class="sidebar">
    <button onclick="showSection('planning')">Planning</button>
    <button onclick="showSection('communique')">Communiqué</button>
    <button onclick="showSection('activite')">Activité</button>
  </div>

  <div class="main-content">
    <h2>Informations disponibles</h2>

    <?php
    $types = ['planning', 'communique', 'activite'];
    foreach ($types as $type) {
      echo "<div id='$type' style='display: none;'>";
      $found = false;
      foreach ($publications as $row) {
        if ($row['type'] === $type) {
          $found = true;
          echo "<div class='info-item'>
                  <h3>" . ucfirst($row['type']) . "</h3>
                  <p><strong>Publié par :</strong> " . htmlspecialchars($row['nom_prof']) . "</p>
                  <p><strong>Date :</strong> " . $row['date_publication'] . "</p>";
          if (!empty($row['contenu'])) {
            echo "<p>" . nl2br(htmlspecialchars($row['contenu'])) . "</p>";
          }
          if (!empty($row['fichier'])) {
            echo "<a href='../assets/pdf/" . $row['fichier'] . "' target='_blank'>📄 Télécharger</a>";
          }
          echo "</div>";
        }
      }
      if (!$found) {
        echo "<div class='info-item'>
                <h3>Aucune information disponible</h3>
                <p>Aucune publication de type " . ucfirst($type) . " n’a été trouvée pour cette filière et ce niveau.</p>
              </div>";
      }
      echo "</div>";
    }
    ?>
  </div>

  <footer>© 2025 IUT Map - Tous droits réservés</footer>

  <script>
    function showSection(sectionId) {
      const sections = ['planning', 'communique', 'activite'];
      sections.forEach(id => {
        document.getElementById(id).style.display = 'none';
      });
      document.getElementById(sectionId).style.display = 'block';
    }
  </script>
</body>
</html>