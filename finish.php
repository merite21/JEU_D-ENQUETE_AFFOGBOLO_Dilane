<?php
include 'config.php';

$message = "";

// INSCRIPTION
if(isset($_POST['inscription'])) {

    $nom = htmlspecialchars($_POST['nom']);
    $email = htmlspecialchars($_POST['email']);
    $motdepasse = password_hash($_POST['motdepasse'], PASSWORD_DEFAULT);

    // Vérifie si email existe
    $check = $conn->prepare("SELECT * FROM joueurs WHERE email=?");
    $check->bind_param("s", $email);
    $check->execute();

    $result = $check->get_result();

    if($result->num_rows > 0) {

        $message = "Email déjà utilisé.";

    } else {

        $sql = $conn->prepare("INSERT INTO joueurs(nom,email,motdepasse) VALUES(?,?,?)");
        $sql->bind_param("sss", $nom, $email, $motdepasse);
        $sql->execute();

        $message = "Compte créé avec succès.";
    }
}

// CONNEXION
if(isset($_POST['connexion'])) {

    $email = htmlspecialchars($_POST['email']);
    $motdepasse = $_POST['motdepasse'];

    $sql = $conn->prepare("SELECT * FROM joueurs WHERE email=?");
    $sql->bind_param("s", $email);
    $sql->execute();

    $result = $sql->get_result();

    if($result->num_rows > 0) {

        $joueur = $result->fetch_assoc();

        if(password_verify($motdepasse, $joueur['motdepasse'])) {

            $_SESSION['nom'] = $joueur['nom'];
            $_SESSION['email'] = $joueur['email'];

            // Mail de connexion
            $sujet = "Nouvelle connexion";

            $contenu = "Le joueur ".$joueur['nom']." vient de se connecter.";

            mail($adminEmail, $sujet, $contenu);

            header("Location: game.php");
            exit();

        } else {

            $message = "Mot de passe incorrect.";
        }

    } else {

        $message = "Compte introuvable.";
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<title>Connexion</title>
<link rel="stylesheet" href="style.css">
</head>
<body>

<div class="form-box">

<h2>Connexion / Inscription</h2>

<p><?php echo $message; ?></p>

<form method="POST">

<input type="text" name="nom" placeholder="Nom">

<input type="email" name="email" placeholder="Email" required>

<input type="password" name="motdepasse" placeholder="Mot de passe" required>

<button type="submit" name="inscription">
Créer un compte
</button>

<button type="submit" name="connexion">
Se connecter
</button>

</form>

</div>

</body>
</html>