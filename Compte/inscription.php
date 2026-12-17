<?php

require_once __DIR__ . "/../connexion_bdd.php";

require_once "../header.php";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $pseudo = trim($_POST['pseudo']);
    $email = trim($_POST['email']);
    $mot_de_passe = $_POST['mot_de_passe'];

    $erreurs = [];

    if (strlen($pseudo) < 3) {
        $erreurs[] = "Le pseudo doit contenir au moins 3 caractères.";
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $erreurs[] = "L'adresse e-mail n'est pas valide.";
    }

    if (strlen($mot_de_passe) < 8) {
        $erreurs[] = "Le mot de passe doit contenir au moins 8 caractères.";
    }

    if (!empty($erreurs)) {

        foreach ($erreurs as $erreur) {
            echo $erreur . "<br>";
        }
    } else {

        $sql = "SELECT pseudo, email FROM utilisateurs
            WHERE pseudo = :pseudo OR email = :email";

        $requete = $pdo->prepare($sql);

        $requete->execute([
            'pseudo' => $pseudo,
            'email' => $email
        ]);

        $utilisateur_existant = $requete->fetch(PDO::FETCH_ASSOC);

        if ($utilisateur_existant) {

            if ($utilisateur_existant['pseudo'] === $pseudo) {
                echo "Ce pseudo est déjà utilisé.<br>";
            }

            if ($utilisateur_existant['email'] === $email) {
                echo "Cette adresse e-mail est déjà utilisée.<br>";
            }
        } else {

            $mot_de_passe_hash = password_hash($mot_de_passe, PASSWORD_DEFAULT);

            $sql = "INSERT INTO utilisateurs (pseudo, email, mot_de_passe)
            VALUES (:pseudo, :email, :mot_de_passe)";

            $requete = $pdo->prepare($sql);

            $requete->execute([
                'pseudo' => $pseudo,
                'email' => $email,
                'mot_de_passe' => $mot_de_passe_hash
            ]);

            echo "Votre compte a été créé avec succès !";
        }
    }
}


?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <title>Inscription - SIO Comics</title>
    <link rel="stylesheet" href="../style.css">
</head>

<body>
    <div class="marge">
        <h1>Créer un compte</h1>

        <form action="inscription.php" method="POST">

            <label for="pseudo">Pseudo :</label>
            <input type="text" id="pseudo" name="pseudo" required>

            <br><br>

            <label for="email">Adresse e-mail :</label>
            <input type="email" id="email" name="email" required>

            <br><br>

            <label for="mot_de_passe">Mot de passe :</label>
            <input type="password" id="mot_de_passe" name="mot_de_passe" required>

            <br><br>

            <button type="submit" class="bouton">Créer mon compte</button>

        </form>
    </div>
</body>

</html>