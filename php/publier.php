<?php
session_start();
require_once '../config/db.php';

// Vérifie que l'enseignant est connecté
if (!isset($_SESSION['enseignant_id'])) {
    echo "<script>
            alert('Session expirée. Veuillez vous reconnecter.');
            window.location.href = '../enseignant/login.html';
          </script>";
    exit();
}

$type = $_POST['type'];
$filieres = $_POST['filiere']; // tableau
$niveaux = $_POST['niveau'];   // tableau
$contenu = trim($_POST['contenu']);
$fichier = $_FILES['fichier'];
$auteur_id = $_SESSION['enseignant_id'];

// Validation selon le type
if ($type === "planning" && (!isset($fichier) || $fichier['error'] !== 0)) {
    echo "<script>
            alert('Le fichier est obligatoire pour un planning.');
            window.history.back();
          </script>";
    exit();
}

if (($type === "communique" || $type === "activite") && $contenu === "") {
    echo "<script>
            alert('Le texte est obligatoire pour ce type de publication.');
            window.history.back();
          </script>";
    exit();
}

// Gestion du fichier
$nom_fichier = null;
if (isset($fichier) && $fichier['error'] === 0) {
    $nom_fichier = time() . '_' . basename($fichier['name']);
    move_uploaded_file($fichier['tmp_name'], '../assets/pdf/' . $nom_fichier);
}

// Insertion pour chaque combinaison filière × niveau
try {
    $sql = "INSERT INTO publications (type, contenu, fichier, filiere_id, niveau_id, auteur_id)
            VALUES (?, ?, ?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);

    foreach ($filieres as $filiere_nom) {
        $filiere_id = $conn->query("SELECT id FROM filieres WHERE nom_filiere = '$filiere_nom'")->fetchColumn();
        if (!$filiere_id) continue;

        foreach ($niveaux as $niveau_nom) {
            $niveau_id = $conn->query("SELECT id FROM niveaux WHERE nom_niveau = '$niveau_nom'")->fetchColumn();
            if (!$niveau_id) continue;

            $stmt->execute([
                $type,
                $contenu !== "" ? $contenu : null,
                $nom_fichier !== "" ? $nom_fichier : null,
                $filiere_id,
                $niveau_id,
                $auteur_id
            ]);
        }
    }

    header("Location: ../enseignant/dashboard.php?success=1");
    exit();
    exit();
} catch (PDOException $e) {
    echo "<script>alert('Erreur SQL : " . $e->getMessage() . "');</script>";
    exit();
}
?>