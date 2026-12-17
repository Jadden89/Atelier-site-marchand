<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SIO Comics</title>
    <link rel="stylesheet" href="/Comics/style.css">
</head>

<body>

    <header>
        <div class="header">
            <img src="/Comics/images/bg-header.jpg" alt="bandeau de fond" class="banniere">

            <div class="texte">
                <a class="Titre" href="/Comics/index.php">
                    <h1 class="Titre">SIO Comics</h1>
                </a>
                <div class="panier">
                    <div class="cote">
                        <a href="/Comics/panier.php" class="bouton">Panier</a>
                    </div>
                    <form class="recherche" action="/Comics/recherche.php" method="GET">
                        <input type="search" name="q" placeholder="Rechercher..." required>
                        <button class="bouton" type="submit">Rechercher</button>
                    </form>
                </div>
            </div>
        </div>

        <nav class="nav">
            <a href="/Comics/index.php">Accueil</a>
            <a href="/Comics/nouveautes.php">Nouveautés</a>

            <div class="menu">
                <button class="deroulant-boutton">Albums ▾</button>
                <div class="deroulant-contenu">
                    <a href="/Comics/Album/omnibus.php">Omnibus</a>
                    <a href="/Comics/Album/deluxe.php">Deluxe</a>
                    <a href="/Comics/Album/integrales.php">Intégrales</a>
                    <a href="/Comics/Album/absolute.php">Absolute</a>
                    <a href="/Comics/Album/hardcover.php">Hardcover</a>
                </div>
            </div>

            <div class="menu">
                <button class="deroulant-boutton">Éditeurs ▾</button>
                <div class="deroulant-contenu">
                    <a href="/Comics/Editeurs/dc.php">DC Comics</a>
                    <a href="/Comics/Editeurs/marvel.php">Marvel Comics</a>
                </div>
            </div>

            <a href="/Comics/Compte/profil.php">Mon profil</a>

            <?php if (isset($_SESSION['id'])): ?>

                <a href="/Comics/Compte/deconnexion.php">Déconnexion</a>

            <?php else: ?>

                <a href="/Comics/Compte/connexion.php">Se connecter</a>

            <?php endif; ?>

        </nav>
    </header>