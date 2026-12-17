
<?php
require_once "../connexion_bdd.php";

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['id'])) {
    header("Location: ../Compte/connexion.php");
    exit;
}

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    die("Accès interdit.");
}

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!$id || $id <= 0) {
    die("Identifiant invalide.");
}

$sql = "DELETE FROM Livre WHERE Num_Livre = :id";
$requete = $pdo->prepare($sql);
$requete->execute(['id' => $id]);

header("Location: livres.php");
exit;
?>
