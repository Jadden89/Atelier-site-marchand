<?php

require_once "connexion_bdd.php";

require_once "header.php";

$recherche = $_GET['q'] ?? '';

$sql = "SELECT * FROM Livre 
        WHERE Titre_Livre LIKE :recherche";

$requete = $pdo->prepare($sql);

$requete->execute([
    'recherche' => '%' . $recherche . '%'
]);

$livres = $requete->fetchAll(PDO::FETCH_ASSOC);

?>

<body>

    <h2 class="nouveautes">Résultats pour la recherche <?= htmlspecialchars($recherche) ?></h2>
    <div class="liste-livres">
        <?php if (count($livres) > 0): ?>
            <?php foreach ($livres as $livre): ?>
                <div class="carte-livre">
                    <img
                        src="<?= htmlspecialchars($livre['images']) ?>" alt="<?= htmlspecialchars($livre['Titre_Livre']) ?>">
                    <h3>
                        <?= htmlspecialchars($livre['Titre_Livre']) ?>
                    </h3>
                    <p class="prix">
                        <?= number_format((float)$livre['Prix'], 2, ',', ' ') ?> €
                    </p>
                    <a class="bouton" href="produit.php?id=<?= (int)$livre['Num_Livre'] ?>">
                        Voir le produit
                    </a>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <p>Aucun comic trouvé.</p>
        <?php endif; ?>
    </div>
    <a href="index.php" class="nouveautes">Retour à l'accueil</a>
</body>

</html>