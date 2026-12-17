<?php

require_once "../connexion_bdd.php";

$sql = "SELECT * FROM Livre WHERE Type_Album='absolute'";
$requete = $pdo->query($sql);

$livres = $requete->fetchAll(PDO::FETCH_ASSOC);

require_once "../header.php";

?>
<div class="bandeau">
    <img src="../images/marvel-comics.jpg" alt="Marvel Comics" class="image">
    <div class="description">
        <h2 class="nom">Marvel Absolute</h2>
        <p>Il convient d'avoir en sa possession au moins un recueil de la collection Marvel Absolute quand on est fan de l'univers Marvel Comics et de tous ses personnages. Leur taille géante embellie par un fourreau, feront trôner fièrement ces albums sur les étagères. Spider-Man, les X-Men ou Captain America, tous les plus grands héros ont eu les honneurs de voir leurs aventures publiées dans cette collection spectaculaire !</p>
    </div>
</div>
<div class="liste-livres">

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

    </body>

    </html>