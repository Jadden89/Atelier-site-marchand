<?php

require_once "../connexion_bdd.php";

$sql = "SELECT * FROM Livre WHERE Type_Album='intégrale'";
$requete = $pdo->query($sql);

$livres = $requete->fetchAll(PDO::FETCH_ASSOC);

require_once "../header.php";

?>
<div class="bandeau">
    <img src="../images/marvel-comics.jpg" alt="Marvel Comics" class="image">
    <div class="description">
        <h2 class="nom">Marvel Integrales</h2>
        <p>C'est dans la collection Marvel Intégrales que Panini Comics a réuni les aventures, du passé jusqu'au présent, des plus célèbres super-héros Marvel Comics. (Re)Découvrez les origines des plus fabuleux personnages Marvel tels Captain America, Iron Man ou les X-Men et (re)plongez avec eux dans les puissantes épopées de la période classique avec des ouvrages de qualité.</p>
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