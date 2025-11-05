<?php
session_start();
require_once '../config/db.php';

$nom = $_POST['nom'];
$code = $_POST['code_acces'];

// Requête sécurisée
$sql = "SELECT * FROM users WHERE nom = ? AND code_acces = ?";
$stmt = $conn->prepare($sql);
$stmt->execute([$nom, $code]);

if ($stmt->rowCount() > 0) {
    // Connexion réussie
    $user = $stmt->fetch();
    $_SESSION['enseignant_id'] = $user['id'];
    $_SESSION['enseignant_nom'] = $user['nom'];

    header("Location: ../enseignant/dashboard.php");
    exit();
} else {
    // Échec : redirection vers la nouvelle page d'erreur
    header("Location: ../enseignant/erreur-connexion.php");
    exit();
}
?>