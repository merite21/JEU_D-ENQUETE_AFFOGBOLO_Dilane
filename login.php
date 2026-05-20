<?php
include 'config.php';

if(isset($_POST['connexion'])) {

    $nom = htmlspecialchars($_POST['nom']);
    $email = htmlspecialchars($_POST['email']);

    $_SESSION['nom'] = $nom;
    $_SESSION['email'] = $email;

    $sql = "INSERT INTO joueurs(nom, email) VALUES (?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ss", $nom, $email);
    $stmt->execute();

    // Envoi du mail lors de la connexion
    $sujet = "Nouvelle connexion au jeu";

    $message = "Un joueur vient de se connecter au jeu.\n\n";
    $message .= "Nom : $nom\n";
    $message .= "Email : $email\n";

    $headers = "From: jeu@enquete.com";

    mail($adminEmail, $sujet, $message, $headers);

    header("Location: game.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="form-box">
    <h2>Connexion au jeu</h2>

    <form method="POST">
        <input type="text" name="nom" placeholder="Votre nom" required>

        <input type="email" name="email" placeholder="Votre email" required>

        <button type="submit" name="connexion">Entrer</button>
    </form>
</div>

</body>
</html>