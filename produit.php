<?php

require_once "connexion_bdd.php";

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!$id || $id <= 0) {
    die("Identifiant du livre invalide.");
}

$sql = "SELECT * FROM livre WHERE Num_Livre = :id";

$requete = $pdo->prepare($sql);

$requete->execute([
    "id" => $id
]);

$livre = $requete->fetch(PDO::FETCH_ASSOC);

if (!$livre) {
    die("Ce comic n'existe pas.");
}

require_once "header.php";

?>

<main class="fiche-produit">

    <div class="image-produit">

        <?php if (!empty($livre['images'])): ?>

            <img
                src="<?= htmlspecialchars($livre['images']) ?>"
                alt="<?= htmlspecialchars($livre['Titre_Livre']) ?>">

        <?php else: ?>

            <p>Image non disponible</p>

        <?php endif; ?>

    </div>

    <div class="informations-produit">

        <h1>
            <?= htmlspecialchars($livre['Titre_Livre']) ?>
        </h1>

        <p>
            <strong>Catégorie :</strong>
            <?= htmlspecialchars($livre['Type_Album']) ?>
        </p>

        <p>
            <strong>ISBN :</strong>
            <?= !empty($livre['ISBN']) ? htmlspecialchars($livre['ISBN']) : "Non renseigné" ?>
        </p>

        <p>
            <strong>Date de publication :</strong>

            <?php
            if (!empty($livre['Date_Publication'])) {
                echo date("d/m/Y", strtotime($livre['Date_Publication']));
            } else {
                echo "Non renseignée";
            }
            ?>

        </p>

        <p class="prix-produit">
            <?= number_format((float)$livre['Prix'], 2, ',', ' ') ?> €
        </p>

        <form action="panier.php" method="POST">
            <input type="hidden" name="id"
                value="<?= $livre['Num_Livre'] ?>">

            <button class="bouton" type="submit">
                Ajouter au panier
            </button>
        </form>

    </div>

</main>
</body>

</html>