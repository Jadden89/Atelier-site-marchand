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
    die("Accès interdit : vous n'êtes pas administrateur.");
}

require_once "../header.php";

?>

<main class="admin">
    <h1>Administration SIO Comics</h1>

    <p>Bienvenue dans votre espace administrateur.</p>

    <div class="admin-menu">
        <a href="livres.php">Gérer les livres</a>
        <a href="ajouter_livre.php">Ajouter un livre</a>
    </div>
</main>

</body>

</html>