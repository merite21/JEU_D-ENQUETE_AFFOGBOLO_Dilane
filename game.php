<?php
include 'config.php';

if(!isset($_SESSION['nom'])) {
    header("Location: login.php");
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Enquête</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="game-container">

    <h1>🔎 Enquête criminelle</h1>

    <p>
        Un vol de diamant a eu lieu dans un musée.
        Trois suspects sont présents.
    </p>

    <h3>Qui est le coupable ?</h3>

    <form id="quizForm">

        <label>
            <input type="radio" name="suspect" value="Pierre">
            Pierre le gardien
        </label>

        <label>
            <input type="radio" name="suspect" value="Marie">
            Marie la directrice
        </label>

        <label>
            <input type="radio" name="suspect" value="Lucas">
            Lucas le technicien
        </label>

        <button type="button" onclick="verifier()">Valider</button>
    </form>

    <div id="resultat"></div>

</div>

<script src="script.js"></script>
</body>
</html>