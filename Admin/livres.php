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

$sql = "SELECT * FROM Livre ORDER BY Titre_Livre ASC";

$requete = $pdo->query($sql);

$livres = $requete->fetchAll(PDO::FETCH_ASSOC);

require_once "../header.php";

?>

<main class="admin-livres">
    <div class="gestion">
        <h1>Gestion des comics</h1>
        <a class="bouton" href="/Comics/Admin/ajouter_livre.php">Ajouter un livre</a>
    </div>
    <p>Nombre de comics : <?= count($livres) ?></p>

    <table>
        <thead>
            <tr>
                <th>Image</th>
                <th>Titre</th>
                <th>Catégorie</th>
                <th>Prix</th>
                <th>Actions</th>
            </tr>
        </thead>

        <tbody>

            <?php foreach ($livres as $livre): ?>

                <tr>
                    <td>
                        <?php if (!empty($livre['images'])): ?>
                            <img
                                src="../<?= htmlspecialchars($livre['images']) ?>"
                                alt="<?= htmlspecialchars($livre['Titre_Livre']) ?>"
                                width="60">
                        <?php endif; ?>
                    </td>

                    <td><?= htmlspecialchars($livre['Titre_Livre']) ?></td>

                    <td><?= htmlspecialchars($livre['Type_Album']) ?></td>

                    <td>
                        <?= number_format((float)$livre['Prix'], 2, ',', ' ') ?> €
                    </td>

                    <td>
                        <a class="bouton" href="modifier_livre.php?id=<?= (int)$livre['Num_Livre'] ?>">
                            Modifier
                        </a>

                        <a class="bouton" href="supprimer_livre.php?id=<?= (int)$livre['Num_Livre'] ?>">
                            Supprimer
                        </a>
                    </td>
                </tr>

            <?php endforeach; ?>

        </tbody>
    </table>

</main>

</body>

</html>