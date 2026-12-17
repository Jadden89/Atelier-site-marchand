<?php

session_start();

require_once "../header.php";

if (!isset($_SESSION['id'])) {
    echo "Vous devez être connecté pour accéder à cette page.";
    exit;
}

?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <title>Mon profil - SIO Comics</title>
</head>

<body>
    <div class="marge">
        <h1>Bienvenue <?php echo htmlspecialchars($_SESSION['pseudo']); ?> !</h1>

        <p>Ton adresse e-mail : <?php echo htmlspecialchars($_SESSION['email']); ?></p>

        <?php

        if (isset($_SESSION['role']) && $_SESSION['role'] === 'admin') : ?>
            <a href="/Comics/Admin/livres.php" class="bouton">Modifier livre</a>
        <?php endif; ?>

        <a href="deconnexion.php" class="bouton">Se déconnecter</a>
    </div>
</body>

</html>