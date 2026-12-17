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
    die("Identifiant du livre invalide.");
}

$sql = "SELECT * FROM Livre WHERE Num_Livre = :id";
$requete = $pdo->prepare($sql);
$requete->execute(['id' => $id]);

$livre = $requete->fetch(PDO::FETCH_ASSOC);

if (!$livre) {
    die("Livre introuvable.");
}

$categories = [
    "Marvel Deluxe",
    "DC Deluxe",
    "Omnibus",
    "DC Omnibus",
    "Marvel Absolute",
    "DC Absolute",
    "Intégrale",
    "DC Intégrale",
    "Marvel Hardcover",
    "DC Hardcover"
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $titre = trim($_POST['titre'] ?? '');
    $isbn = trim($_POST['isbn'] ?? '');
    $date = $_POST['date'] ?? '';
    $categorie = $_POST['categorie'] ?? '';
    $prix = $_POST['prix'] ?? '';

    if ($titre === '' || !in_array($categorie, $categories)) {
        die("Veuillez remplir correctement les champs.");
    }

    $sql = "UPDATE Livre SET
                Titre_Livre = :titre,
                ISBN = :isbn,
                Date_Publication = :date,
                Type_Album = :categorie,
                Prix = :prix
            WHERE Num_Livre = :id";

    $requete = $pdo->prepare($sql);

    $requete->execute([
        'titre' => $titre,
        'isbn' => $isbn !== '' ? $isbn : null,
        'date' => $date !== '' ? $date : null,
        'categorie' => $categorie,
        'prix' => $prix !== '' ? $prix : null,
        'id' => $id
    ]);

    header("Location: livres.php");
    exit;
}

require_once "../header.php";
?>

<h1>Modifier un comic</h1>

<form method="POST">

    <label>Titre :</label>
    <input type="text" name="titre"
        value="<?= htmlspecialchars($livre['Titre_Livre']) ?>"
        required>

    <label>ISBN :</label>
    <input type="text" name="isbn"
        value="<?= htmlspecialchars($livre['ISBN'] ?? '') ?>">

    <label>Date de publication :</label>
    <input type="date" name="date"
        value="<?= htmlspecialchars($livre['Date_Publication'] ?? '') ?>">

    <label>Catégorie :</label>
    <select name="categorie" required>
        <?php foreach ($categories as $categorie): ?>
            <option value="<?= htmlspecialchars($categorie) ?>"
                <?= $livre['Type_Album'] === $categorie ? 'selected' : '' ?>>
                <?= htmlspecialchars($categorie) ?>
            </option>
        <?php endforeach; ?>
    </select>

    <label>Prix :</label>
    <input type="number" name="prix" step="0.01"
        value="<?= htmlspecialchars($livre['Prix'] ?? '') ?>">

    <button type="submit" class="bouton">Enregistrer les modifications</button>

</form>