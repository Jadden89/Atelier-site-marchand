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

$erreur = "";
$succes = "";

$categories = [
    "Marvel Deluxe",
    "Omnibus",
    "Marvel Absolute",
    "Intégrale",
    "Marvel Hardcover",
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $titre = trim($_POST['titre'] ?? '');
    $isbn = trim($_POST['isbn'] ?? '');
    $date = $_POST['date'] ?? '';
    $categorie = $_POST['categorie'] ?? '';
    $prix = $_POST['prix'] ?? '';

    if (
        $titre === '' ||
        !in_array($categorie, $categories, true) ||
        !is_numeric($prix) ||
        (float)$prix < 0
    ) {
        $erreur = "Veuillez vérifier les informations saisies.";
    } else {

        if ($date !== '') {
            $dateObj = DateTime::createFromFormat('!Y-m-d', $date);

            if (!$dateObj || $dateObj->format('Y-m-d') !== $date) {
                $erreur = "Date invalide.";
            }
        }

        if ($erreur === "" && strlen($isbn) > 20) {
            $erreur = "L'ISBN ne doit pas dépasser 20 caractères.";
        }

        if ($erreur === "") {

            $image = null;

            if (isset($_FILES['image']) && $_FILES['image']['error'] !== UPLOAD_ERR_NO_FILE) {

                if ($_FILES['image']['error'] !== UPLOAD_ERR_OK) {
                    $erreur = "Erreur lors de l'envoi de l'image.";
                } elseif ($_FILES['image']['size'] > 5 * 1024 * 1024) {
                    $erreur = "L'image ne doit pas dépasser 5 Mo.";
                } else {

                    $finfo = new finfo(FILEINFO_MIME_TYPE);
                    $mime = $finfo->file($_FILES['image']['tmp_name']);

                    $typesAutorises = [
                        'image/jpeg' => 'jpg',
                        'image/png' => 'png',
                        'image/webp' => 'webp'
                    ];

                    if (!isset($typesAutorises[$mime])) {
                        $erreur = "Format d'image non autorisé.";
                    } else {

                        $dossier = "../images/";

                        $nomImage = bin2hex(random_bytes(16)) . "." . $typesAutorises[$mime];

                        if (!move_uploaded_file(
                            $_FILES['image']['tmp_name'],
                            $dossier . $nomImage
                        )) {
                            $erreur = "Impossible d'enregistrer l'image.";
                        } else {
                            $image = "images/" . $nomImage;
                        }
                    }
                }
            }

            if ($erreur === "") {

                $sql = "INSERT INTO Livre
                        (Titre_Livre, ISBN, Date_Publication, Type_Album, Prix, images)
                        VALUES
                        (:titre, :isbn, :date, :categorie, :prix, :image)";

                $requete = $pdo->prepare($sql);

                $requete->execute([
                    'titre' => $titre,
                    'isbn' => $isbn !== '' ? $isbn : null,
                    'date' => $date !== '' ? $date : null,
                    'categorie' => $categorie,
                    'prix' => $prix,
                    'image' => $image
                ]);

                $succes = "Le comic a bien été ajouté !";
            }
        }
    }
}

require_once "../header.php";
?>


<main class="ajout-livre">

    <h1>Ajouter un comic</h1>

    <?php if ($erreur !== ""): ?>
        <p class="message-erreur">
            <?= htmlspecialchars($erreur) ?>
        </p>
    <?php endif; ?>

    <?php if ($succes !== ""): ?>
        <p class="message-succes">
            <?= htmlspecialchars($succes) ?>
        </p>
    <?php endif; ?>

    <form method="POST" enctype="multipart/form-data">

        <label for="titre">Titre du comic</label>
        <input type="text" id="titre" name="titre" required>

        <label for="isbn">ISBN</label>
        <input type="text" id="isbn" name="isbn" maxlength="20">

        <label for="date">Date de publication</label>
        <input type="date" id="date" name="date">

        <label for="categorie">Type d'album</label>

        <select id="categorie" name="categorie" required>
            <option value="">Choisir une catégorie</option>

            <?php foreach ($categories as $categorie): ?>
                <option value="<?= htmlspecialchars($categorie) ?>">
                    <?= htmlspecialchars($categorie) ?>
                </option>
            <?php endforeach; ?>

        </select>

        <label for="prix">Prix (€)</label>
        <input
            type="number"
            id="prix"
            name="prix"
            min="0"
            step="0.01"
            required>

        <label for="image">Couverture du comic</label>
        <input
            type="file"
            id="image"
            name="image"
            accept="image/jpeg,image/png,image/webp">

        <button class="marge-bouton" type="submit">Ajouter le comic</button>

    </form>

    <a class="bouton" href="livres.php">Retour à la gestion des livres</a>

</main>

</body>

</html>