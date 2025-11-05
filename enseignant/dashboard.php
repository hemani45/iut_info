<?php
session_start();
header("Cache-Control: no-cache, no-store, must-revalidate");
header("Pragma: no-cache");
header("Expires: 0");
if (!isset($_SESSION['enseignant_id'])) {
    header("Location: login.php");
    exit();
}
require_once '../config/db.php';

$auteur_id = $_SESSION['enseignant_id'];
$sql = "SELECT p.*, f.nom_filiere, n.nom_niveau 
        FROM publications p
        JOIN filieres f ON p.filiere_id = f.id
        JOIN niveaux n ON p.niveau_id = n.id
        WHERE p.auteur_id = ?
        ORDER BY p.date_publication DESC";
$stmt = $conn->prepare($sql);
$stmt->execute([$auteur_id]);
$publications = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>IUT Map - Tableau de bord Enseignant</title>
  <link href="https://fonts.googleapis.com/css2?family=Quicksand:wght@400;600&display=swap" rel="stylesheet">
</head>
<body>
<?php if (isset($_GET['success']) && $_GET['success'] == 1): ?>
  <div id="flash-message" style="
    position: fixed;
    top: 20px;
    right: 20px;
    background-color: #d4edda;
    color: #155724;
    padding: 12px 18px;
    border-radius: 8px;
    box-shadow: 0 0 10px rgba(0,0,0,0.2);
    font-weight: bold;
    z-index: 9999;
    animation: fadeOut 0.5s ease-in-out 2s forwards;
  ">
    ✅ Publication effectuée pour toutes les filières et niveaux sélectionnés.
  </div>
<?php endif; ?>

<style>
@keyframes fadeOut {
  to {
    opacity: 0;
    transform: translateY(-10px);
    visibility: hidden;
  }
}
</style>
  <div class="overlay"></div>

  <div class="sidebar">
    <button onclick="showSection('formulaire')">Publier une info</button>
    <button onclick="showSection('publications')">Voir mes publications</button>
    <form action="../php/deconnexion.php" method="POST">
      <button type="submit">Déconnexion</button>
    </form>
  </div>

  <div class="main-content">
    <div id="formulaire" style="display: block;">
      <h2>Publier une information</h2>
      <form action="../php/publier.php" method="POST" enctype="multipart/form-data">
        <select name="type" required>
          <option value="">Type d'information</option>
          <option value="planning">Planning</option>
          <option value="communique">Communiqué</option>
          <option value="activite">Activité</option>
        </select>

        <div class="custom-multiselect">
  <div class="select-box" onclick="toggleDropdown()">Choisir la/les filière(s) ▾</div>
  <div class="checkboxes" id="checkboxes" style="display: none;">
    <label><input type="checkbox" name="filiere[]" value="glo"> GLO</label>
    <label><input type="checkbox" name="filiere[]" value="rsi"> RSI</label>
    <label><input type="checkbox" name="filiere[]" value="rt"> RT</label>
    <label><input type="checkbox" name="filiere[]" value="maka"> MAKA</label>
    <label><input type="checkbox" name="filiere[]" value="iia"> IIA</label>
    <label><input type="checkbox" name="filiere[]" value="gp"> GP</label>
    <label><input type="checkbox" name="filiere[]" value="cie"> CIE</label>
  </div>
</div>

<div class="custom-multiselect-niveau">
  <div class="select-box" onclick="toggleNiveau()">Choisir le/les niveau(x) ▾</div>
  <div class="checkboxes" id="checkboxes-niveau" style="display: none;">
    <label><input type="checkbox" name="niveau[]" value="niveau1"> Niveau 1</label>
    <label><input type="checkbox" name="niveau[]" value="niveau2"> Niveau 2</label>
    <label><input type="checkbox" name="niveau[]" value="licence"> Licence</label>
    <label><input type="checkbox" name="niveau[]" value="master1"> Master 1</label>
    <label><input type="checkbox" name="niveau[]" value="master2"> Master 2</label>
    <label><input type="checkbox" name="niveau[]" value="doctorat"> Doctorat</label>
  </div>
</div>

        <textarea name="contenu" placeholder="Texte du communiqué (optionnel)"></textarea>
        <input type="file" name="fichier" accept=".pdf,.jpg,.jpeg,.png" />
        <button type="submit">Publier</button>
      </form>
    </div>

    <div id="publications" style="display: none;">
      <h2>Mes publications</h2>
      <table>
        <tr>
          <th>Type</th>
          <th>Filière</th>
          <th>Niveau</th>
          <th>Date</th>
          <th>Fichier</th>
        </tr>
        <?php foreach ($publications as $pub): ?>
        <tr>
          <td><?= htmlspecialchars($pub['type']) ?></td>
          <td><?= htmlspecialchars($pub['nom_filiere']) ?></td>
          <td><?= htmlspecialchars($pub['nom_niveau']) ?></td>
          <td><?= htmlspecialchars($pub['date_publication']) ?></td>
          <td>
            <?php if (!empty($pub['fichier'])): ?>
              <a class="download-link" href="../uploads/<?= htmlspecialchars($pub['fichier']) ?>" download>Télécharger</a>
            <?php else: ?>
              Aucun fichier
            <?php endif; ?>
          </td>
        </tr>
        <?php endforeach; ?>
        <div style="margin-bottom: 20px;">
  <select id="filtreFiliere">
    <option value="">Toutes les filières</option>
    <option value="GLO">GLO</option>
    <option value="RSI">RSI</option>
    <option value="RT">RT</option>
    <option value="MAKA">MAKA</option>
    <option value="IIA">IIA</option>
    <option value="GP">GP</option>
    <option value="CIE">CIE</option>
  </select>

  <select id="filtreNiveau" style="margin-left: 10px;">
    <option value="">Tous les niveaux</option>
    <option value="Niveau 1">Niveau 1</option>
    <option value="Niveau 2">Niveau 2</option>
    <option value="Licence">Licence</option>
    <option value="Master 1">Master 1</option>
    <option value="Master 2">Master 2</option>
    <option value="Doctorat">Doctorat</option>
  </select>
</div>
      </table>
    </div>
  </div>

  <footer>© 2025 IUT Map - Tous droits réservés</footer>

  <script>
    function showSection(sectionId) {
      document.getElementById('formulaire').style.display = 'none';
      document.getElementById('publications').style.display = 'none';
      document.getElementById(sectionId).style.display = 'block';
    }
  </script>
  <script>
  const typeSelect = document.querySelector('select[name="type"]');
  const contenuField = document.querySelector('textarea[name="contenu"]');
  const fichierField = document.querySelector('input[name="fichier"]');
  const form = document.querySelector('form');

  function appliquerContraintes() {
    const type = typeSelect.value;

    if (type === "planning") {
      fichierField.required = true;
      contenuField.required = false;
    } else if (type === "communique" || type === "activite") {
      fichierField.required = false;
      contenuField.required = true;
    } else {
      fichierField.required = false;
      contenuField.required = false;
    }
  }

  typeSelect.addEventListener("change", appliquerContraintes);

  form.addEventListener("submit", function (e) {
    appliquerContraintes();
    if (
      (typeSelect.value === "planning" && !fichierField.value) ||
      ((typeSelect.value === "communique" || typeSelect.value === "activite") && contenuField.value.trim() === "")
    ) {
      e.preventDefault();
      alert("Veuillez remplir les champs obligatoires selon le type choisi.");
    }
  });
</script>
<script>
  const filtreFiliere = document.getElementById('filtreFiliere');
  const filtreNiveau = document.getElementById('filtreNiveau');
  const lignes = document.querySelectorAll('#publications table tr:not(:first-child)');

  function filtrer() {
    const filiere = filtreFiliere.value.toLowerCase();
    const niveau = filtreNiveau.value.toLowerCase();

    lignes.forEach(ligne => {
      const filiereCell = ligne.children[1].textContent.toLowerCase();
      const niveauCell = ligne.children[2].textContent.toLowerCase();

      const matchFiliere = !filiere || filiereCell.includes(filiere);
      const matchNiveau = !niveau || niveauCell.includes(niveau);

      ligne.style.display = (matchFiliere && matchNiveau) ? '' : 'none';
    });
  }

  filtreFiliere.addEventListener('change', filtrer);
  filtreNiveau.addEventListener('change', filtrer);
</script>
<script>
  function toggleDropdown() {
    const checkboxes = document.getElementById("checkboxes");
    checkboxes.style.display = checkboxes.style.display === "block" ? "none" : "block";
  }

  // Fermer si on clique ailleurs
  window.addEventListener("click", function(e) {
    const box = document.querySelector(".custom-multiselect");
    if (!box.contains(e.target)) {
      document.getElementById("checkboxes").style.display = "none";
    }
  });
</script>
<script>
  function toggleNiveau() {
    const checkboxes = document.getElementById("checkboxes-niveau");
    checkboxes.style.display = checkboxes.style.display === "block" ? "none" : "block";
  }

  window.addEventListener("click", function(e) {
    const box = document.querySelector(".custom-multiselect-niveau");
    if (!box.contains(e.target)) {
      document.getElementById("checkboxes-niveau").style.display = "none";
    }
  });
</script>

</body>
</html>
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
    }

    .overlay {
      position: absolute;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      background-color: rgba(0, 0, 0, 0.6);
      z-index: 0;
    }

    .sidebar {
      width: 250px;
      background: rgba(255, 255, 255, 0.1);
      backdrop-filter: blur(10px);
      padding: 30px 20px;
      color: #fff;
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
      color: #fff;
      overflow-y: auto;
    }

    .main-content h2 {
      color: #fca311;
      margin-bottom: 20px;
    }

    form select, form textarea, form input[type="file"], form button {
      display: block;
      width: 100%;
      margin-bottom: 15px;
      padding: 10px;
      border-radius: 10px;
      border: none;
      font-size: 1rem;
    }

    form button {
      background-color: #fca311;
      color: white;
      cursor: pointer;
    }

    form button:hover {
      background-color: #ffb703;
    }

    table {
      width: 100%;
      border-collapse: collapse;
      background: rgba(255, 255, 255, 0.1);
      backdrop-filter: blur(5px);
      color: #fff;
    }

    th, td {
      padding: 10px;
      border-bottom: 1px solid #ccc;
      text-align: left;
    }

    th {
      color: #fca311;
    }

    a.download-link {
      color: #fca311;
      text-decoration: underline;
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
    .custom-multiselect {
  position: relative;
  background: white;
  border-radius: 10px;
  margin-bottom: 15px;
  color: black;
}

.select-box {
  padding: 10px;
  border-radius: 10px;
  cursor: pointer;
  background-color: #fff;
}

.checkboxes {
  position: absolute;
  background: white;
  border-radius: 10px;
  padding: 10px;
  margin-top: 5px;
  z-index: 10;
  box-shadow: 0 0 10px rgba(0,0,0,0.2);
}

.checkboxes label {
  display: block;
  margin-bottom: 5px;
  font-size: 0.95rem;
}
.custom-multiselect-niveau {
  position: relative;
  background: white;
  border-radius: 10px;
  margin-bottom: 15px;
  color: black;
}

.custom-multiselect-niveau .select-box {
  padding: 10px;
  border-radius: 10px;
  cursor: pointer;
  background-color: #fff;
}

#checkboxes-niveau {
  position: absolute;
  background: white;
  border-radius: 10px;
  padding: 10px;
  margin-top: 5px;
  z-index: 10;
  box-shadow: 0 0 10px rgba(0,0,0,0.2);
  color: black;
  width: 100%;
}

#checkboxes-niveau label {
  display: block;
  margin-bottom: 5px;
  font-size: 0.95rem;
}
  </style>