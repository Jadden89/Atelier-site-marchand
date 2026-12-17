<?php

require_once "../connexion_bdd.php";

$sql = "SELECT * FROM Livre WHERE Type_Album='hardcover'";
$requete = $pdo->query($sql);

$livres = $requete->fetchAll(PDO::FETCH_ASSOC);

require_once "../header.php";

?>
<div class="bandeau">
    <img src="../images/marvel-comics.jpg" alt="Marvel Comics" class="image">
    <div class="description">
        <h2 class="nom">Marvel Hardcover</h2>
        <p>Que ce soit pour les collectionneurs avertis de comics VF comme pour les lecteurs les plus assidus, la collection Panini Comics Marvel Omnibus est un incontournable pour apprécier les grandes épopées comme Onslaught, Ultimate Spider-Man, La saga du Clone et bien plus encore. Le tout dans des pavés à la pagination conséquente pour avoir des belles heures de lecture et aussi, en même temps, pour faire de beaux bras musclés !</p>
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