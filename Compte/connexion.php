<?php

session_start();

require_once __DIR__ . "/../connexion_bdd.php";

require_once "../header.php";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $email = trim($_POST['email']);
    $mot_de_passe = $_POST['mot_de_passe'];

    $sql = "SELECT * FROM utilisateurs WHERE email = :email";

    $requete = $pdo->prepare($sql);

    $requete->execute([
        'email' => $email
    ]);

    $utilisateur = $requete->fetch(PDO::FETCH_ASSOC);

    if ($utilisateur && password_verify($mot_de_passe, $utilisateur['mot_de_passe'])) {

        session_regenerate_id(true);

        $_SESSION['id'] = $utilisateur['id'];
        $_SESSION['pseudo'] = $utilisateur['pseudo'];
        $_SESSION['email'] = $utilisateur['email'];
        $_SESSION['role'] = $utilisateur['role'];

        echo "Connexion réussie !";
    } else {

        echo "Adresse e-mail ou mot de passe incorrect.";
    }
}

?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <title>Connexion - SIO Comics</title>
    <link rel="stylesheet" href="../style.css">
</head>

<body>
    <div class="marge">
        <h1>Se connecter</h1>
        <form class="connexion" action="connexion.php" method="POST">

            <label for="email">Adresse e-mail :</label>
            <input type="email" id="email" name="email" required>

            <br><br>

            <label for="mot_de_passe">Mot de passe :</label>
            <input type="password" id="mot_de_passe" name="mot_de_passe" required>

            <br><br>

            <button type="submit" class="bouton">Se connecter</button>
        </form>

        <a href="/Comics/Compte/inscription" class="bouton">S'inscrire</a>
    </div>
</body>

</html>