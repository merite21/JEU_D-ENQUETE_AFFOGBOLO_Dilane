function verifier() {

    let choix = document.querySelector('input[name="suspect"]:checked');

    if(!choix) {
        alert("Choisissez un suspect !");
        return;
    }

    let score = 0;

    if(choix.value === "Lucas") {
        score = 10;
        document.getElementById("resultat").innerHTML =
            "✅ Bravo ! Lucas est le coupable.";
    } else {
        document.getElementById("resultat").innerHTML =
            "❌ Mauvaise réponse.";
    }

    setTimeout(() => {
        window.location.href = "finish.php?score=" + score;
    }, 2000);
}