<?php

require_once "connexion_bdd.php";

$sql = "SELECT * FROM Livre WHERE Type_Album='nouveautes'";
$requete = $pdo->query($sql);

$livres = $requete->fetchAll(PDO::FETCH_ASSOC);

require_once "header.php";

?>

<div class="bandeau">
    <img src="images/marvel-comics.jpg" alt="Marvel Comics" class="image">
    <div class="description">
        <h2 class="nom">NOUVEAUTÉS</h2>
        <p>Les sorties de la semaines</p>
    </div>
</div>
<div class="liste-livres">

    <?php if (empty($livres)): ?>

        <p>Aucune nouveauté disponible pour le moment.</p>

    <?php else: ?>

        <?php foreach ($livres as $livre): ?>

            <div class="carte-livre">

                <img
                    src="../<?= htmlspecialchars($livre['images']) ?>"
                    alt="<?= htmlspecialchars($livre['Titre_Livre']) ?>">

                <h3>
                    <?= htmlspecialchars($livre['Titre_Livre']) ?>
                </h3>

                <p class="prix">
                    <?= number_format((float)$livre['Prix'], 2, ',', ' ') ?> €
                </p>

                <a class="bouton" href="../produit.php?id=<?= (int)$livre['Num_Livre'] ?>">
                    Voir le produit
                </a>

            </div>

        <?php endforeach; ?>


    <?php endif; ?>

    </body>

    </html>