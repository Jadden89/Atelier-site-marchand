<?php

require_once "../connexion_bdd.php";

require_once "../header.php";

$sql = "SELECT * FROM Livre";
$requete = $pdo->query($sql);

$livres = $requete->fetchAll(PDO::FETCH_ASSOC);

?>

<div class="bandeau">
    <img src="../images/marvel-comics.jpg" alt="Marvel Comics" class="image">
    <div class="description">
        <h2 class="nom">Marvel Comics</h2>
        <p>Marvel Comics est certainement l'éditeur américain le plus connu dans nos contrées avec ses personnages qui ont émerveillé (et converti) plusieurs générations de fans en France depuis la grande époque de Strange. Aujourd'hui, les héros Marvel sont publiés en VF exclusivement chez Panini Comics France. Vous pouvez alors retrouver tous les personnages tels les Avengers, Spider-Man, Venom ou les X-Men et même l'univers Star Wars !</p>
    </div>
</div>
<div class="liste-livres">

    <?php foreach ($livres as $livre): ?>

        <div class="carte-livre">

            <img
                src="../<?= htmlspecialchars($livre['images']) ?>"
                alt="<?= htmlspecialchars($livre['Titre_Livre']) ?>">

            <h3><?= htmlspecialchars($livre['Titre_Livre']) ?></h3>

            <p class="prix">
                <?= number_format((float)$livre['Prix'], 2, ',', ' ') ?> €
            </p>

            <a class="bouton" href="../produit.php?id=<?= (int)$livre['Num_Livre'] ?>">
                Voir le produit
            </a>

        </div>

    <?php endforeach; ?>

</div>
</body>

</html>