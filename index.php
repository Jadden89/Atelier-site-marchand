<?php

require_once "connexion_bdd.php";

$sql = "SELECT * FROM Livre LIMIT 5";
$requete = $pdo->query($sql);

$livres = $requete->fetchAll(PDO::FETCH_ASSOC);

require_once "header.php";

?>

<div class="entete">
    <h2>SIO Comics : La sélection des meilleurs comics en VF !</h2>

</div>

<h2 class="nouveautes">NOUVEAUTÉS</h2>

<div class="liste-livres">

    <?php foreach ($livres as $livre): ?>

        <div class="carte-livre">

            <img src="<?= htmlspecialchars($livre['images']) ?>"
                alt="<?= htmlspecialchars($livre['Titre_Livre']) ?>">

            <h3><?= htmlspecialchars($livre['Titre_Livre']) ?></h3>

            <p class="prix">
                <?= number_format((float)$livre['Prix'], 2, ',', ' ') ?> €
            </p>

            <a class="bouton" href="produit.php?id=<?= (int)$livre['Num_Livre'] ?>">
                Voir le produit
            </a>

        </div>

    <?php endforeach; ?>

</div>

</body>

</html>