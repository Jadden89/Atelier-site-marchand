<?php
require_once "connexion_bdd.php";

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['panier'])) {
    $_SESSION['panier'] = [];
}

if (
    $_SERVER['REQUEST_METHOD'] === 'POST'
    && isset($_POST['action'])
) {

    $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
    $action = $_POST['action'];

    if ($id && isset($_SESSION['panier'][$id])) {

        if ($action === 'augmenter') {
            $_SESSION['panier'][$id]++;
        } elseif ($action === 'diminuer') {
            $_SESSION['panier'][$id]--;

            if ($_SESSION['panier'][$id] <= 0) {
                unset($_SESSION['panier'][$id]);
            }
        } elseif ($action === 'supprimer') {
            unset($_SESSION['panier'][$id]);
        }
    }

    header("Location: panier.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);

    if ($id && $id > 0) {

        $sql = "SELECT Num_Livre FROM Livre WHERE Num_Livre = :id";
        $requete = $pdo->prepare($sql);
        $requete->execute(['id' => $id]);

        if ($requete->fetch()) {

            if (isset($_SESSION['panier'][$id])) {
                $_SESSION['panier'][$id]++;
            } else {
                $_SESSION['panier'][$id] = 1;
            }
        }
    }

    header("Location: panier.php");
    exit;
}

$livres = [];
$total = 0;

if (!empty($_SESSION['panier'])) {

    $ids = array_keys($_SESSION['panier']);
    $placeholders = implode(',', array_fill(0, count($ids), '?'));

    $sql = "SELECT * FROM Livre WHERE Num_Livre IN ($placeholders)";
    $requete = $pdo->prepare($sql);
    $requete->execute($ids);

    $livres = $requete->fetchAll(PDO::FETCH_ASSOC);
}

require_once "header.php";
?>
<div class="marge">
    <h1 class="nom">Mon panier</h1>

    <?php if (empty($livres)): ?>

        <p>Ton panier est vide.</p>

    <?php else: ?>

        <?php foreach ($livres as $livre): ?>

            <?php
            $id = $livre['Num_Livre'];
            $quantite = $_SESSION['panier'][$id];
            $prix = (float) $livre['Prix'];
            $sousTotal = $prix * $quantite;
            $total += $sousTotal;
            ?>

            <div class="article-panier">
                <h2><?= htmlspecialchars($livre['Titre_Livre']) ?></h2>

                <p>Prix unitaire : <?= number_format($prix, 2, ',', ' ') ?> €</p>

                <p>Quantité : <?= $quantite ?></p>

                <form method="POST" action="panier.php">
                    <input type="hidden" name="id"
                        value="<?= $id ?>">

                    <button class="bouton" type="submit" name="action" value="diminuer">
                        -
                    </button>

                    <button class="bouton" type="submit" name="action" value="augmenter">
                        +
                    </button>

                    <button class="bouton" type="submit" name="action" value="supprimer">
                        Supprimer
                    </button>
                </form>

                <p>Sous-total : <?= number_format($sousTotal, 2, ',', ' ') ?> €</p>
            </div>

        <?php endforeach; ?>

        <h2>Total : <?= number_format($total, 2, ',', ' ') ?> €</h2>

    <?php endif; ?>
</div>