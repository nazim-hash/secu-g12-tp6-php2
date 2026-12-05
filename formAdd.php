<?php
/*
 * TP 6 - PHP (part 2) : formulaire d'ajout d'une personne
 * Flux : index.php -> formAdd.php -> addPerson.php -> (redirection) index.php
 *
 * NB : remplacer chaque "slide XX" par le numéro réel du slide du cours.
 */

// Démarrage de la session, pour lire un éventuel message d'erreur laissé par addPerson.php (slide XX)
session_start();

// Opérateur ?? : valeur de la session si elle existe, sinon chaîne vide (slide XX)
$erreur = $_SESSION["erreur"] ?? "";
// unset() : on efface le message pour qu'il ne s'affiche qu'une seule fois (slide XX)
unset($_SESSION["erreur"]);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Ajouter une personne</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="conteneur-form">

    <?php
    // Structure conditionnelle if (slide XX) : on n'affiche l'erreur que s'il y en a une
    if ($erreur !== "") {
        echo '<p class="erreur">' . htmlspecialchars($erreur, ENT_QUOTES, "UTF-8") . '</p>';
    }
    ?>

    <!-- Formulaire HTML : les données sont envoyées en POST à addPerson.php (attributs action et method, slide XX) -->
    <form action="addPerson.php" method="post">
        <p>
            <label>Nom:
                <!-- name="nom" : clé qu'on retrouvera dans $_POST["nom"] -->
                <input type="text" name="nom" maxlength="50" required>
            </label>
        </p>
        <p>
            <label>Prénom:
                <input type="text" name="prenom" maxlength="50" required>
            </label>
        </p>
        <p>
            <label>Points:
                <input type="number" name="points" min="0" step="1" required>
            </label>
        </p>
        <p>
            <button type="submit" class="btn btn-bleu">Ajouter</button>
            <!-- Annuler : ce bouton envoie vers index.php sans validation, donc sans rien ajouter (formaction, slide XX) -->
            <button type="submit" class="btn btn-bleu" formaction="index.php" formmethod="get" formnovalidate>Annuler</button>
        </p>
    </form>

</div>

</body>
</html>