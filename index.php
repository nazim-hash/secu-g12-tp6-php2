<?php
/*
 * TP 6 - PHP (part 2) : page principale (affichage du tableau)
 *
 * NB : remplacer chaque "slide XX" par le numéro réel du slide du cours.
 */

// Démarrage de la session : permet de conserver $persons entre les pages (vu dans le slide XX)
session_start();

// Tableau $persons déclaré dans index.php : tableau de tableaux associatifs
// dont les attributs sont nom, prenom, points (tableaux associatifs, vus dans le slide XX)
$persons = [
    ["nom" => "nom1", "prenom" => "prenom1", "points" => 5],
    ["nom" => "nom2", "prenom" => "prenom2", "points" => 10],
    ["nom" => "nom3", "prenom" => "prenom3", "points" => 15],
];

// Superglobale $_SESSION (vue dans le slide XX) :
// - 1ère visite : on enregistre le tableau initial dans la session
// - visites suivantes : on reprend le tableau de la session (avec les ajouts/suppressions faits dans les autres pages)
if (!isset($_SESSION["persons"])) {
    $_SESSION["persons"] = $persons;
} else {
    $persons = $_SESSION["persons"];
}

// Nombre de lignes : fonction native count(), vue dans le slide XX
$lignes = count($persons);

// Total des points : array_column() extrait la colonne "points", array_sum() les additionne (fonctions natives, slide XX)
$points = array_sum(array_column($persons, "points"));
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Gestion des personnes</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<!-- Conteneur principal : id="table_container", repris du TP4 -->
<div id="table_container">

    <!-- Tableau : id="table_persons", repris du TP4 -->
    <table id="table_persons">
        <thead>
            <tr>
                <th>N°</th>
                <th>Nom</th>
                <th>Prénom</th>
                <th>Points</th>
                <th>Select</th>
            </tr>
        </thead>
        <tbody>
            <?php
            // Boucle foreach sur le tableau $persons ($index = position, $person = tableau associatif), vue dans le slide XX
            foreach ($persons as $index => $person) {
            ?>
            <!-- Ligne de données : classe "row" ; colonnes dans l'ordre col_number, col_text, col_text, col_number, col_chkbox -->
            <tr class="row">
                <!-- Numéro calculé dynamiquement à partir de la position ($index commence à 0, d'où + 1) -->
                <td class="col_number"><?php echo $index + 1; ?></td>
                <!-- htmlspecialchars() : échappe les caractères HTML pour éviter l'injection de code (XSS), slide XX -->
                <td class="col_text"><?php echo htmlspecialchars($person["nom"], ENT_QUOTES, "UTF-8"); ?></td>
                <td class="col_text"><?php echo htmlspecialchars($person["prenom"], ENT_QUOTES, "UTF-8"); ?></td>
                <td class="col_number"><?php echo (int) $person["points"]; ?></td>
                <td class="col_chkbox"><input type="checkbox"></td>
            </tr>
            <?php
            }
            ?>
        </tbody>
    </table>

    <!-- Espace résumé (id="container_summary", repris du TP4) : id="p1" (nombre de lignes) et id="p3" (total des points) -->
    <div id="container_summary">
        <p id="p1"><?php echo $lignes; ?> ligne(s)</p>
        <p id="p2"></p>
        <p id="p3">Total point(s)= <?php echo $points; ?></p>
    </div>

    <!-- Boutons de contrôle (id="container_btn", classes btn-consol / btn-del / btn-add, repris du TP4) :
         chaque bouton envoie vers la page correspondante (formulaires HTML, slide XX) -->
    <div id="container_btn">
        <form action="dataJson.php" method="get">
            <button type="submit" class="btn-consol">Console Tableau</button>
        </form>
        <form action="formDelete.php" method="get">
            <button type="submit" class="btn-del">Supprimer</button>
        </form>
        <form action="formAdd.php" method="get">
            <button type="submit" class="btn-add">Ajouter</button>
        </form>
    </div>

</div>

</body>
</html>