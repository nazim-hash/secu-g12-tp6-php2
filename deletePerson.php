<?php
/*
 * TP 6 - PHP (part 2) : traitement de la suppression d'une personne
 * Reçoit l'id de formDelete.php, le valide côté serveur, puis redirige.
 *
 * NB : remplacer chaque "slide XX" par le numéro réel du slide du cours.
 */

// Démarrage de la session pour accéder à $_SESSION["persons"] (slide XX)
session_start();

// Cette page ne traite que les envois de formulaire (méthode POST).
// Si on y arrive autrement (ex. en tapant l'adresse), on retourne à index.php.
// $_SERVER["REQUEST_METHOD"] : méthode HTTP de la requête (slide XX)
if ($_SERVER["REQUEST_METHOD"] !== "POST" || !isset($_SESSION["persons"])) {
    // header("Location: ...") : redirection vers une autre page (slide XX) ; exit arrête le script
    header("Location: index.php");
    exit;
}

// Récupération du champ name="id" ; is_string() écarte les valeurs qui ne sont pas du texte (slide XX)
$idSaisi = "";
if (isset($_POST["id"]) && is_string($_POST["id"])) {
    $idSaisi = trim($_POST["id"]);
}

// Nombre de personnes actuellement dans le tableau : fonction native count() (slide XX)
$nombre = count($_SESSION["persons"]);

// Validation côté serveur (obligatoire) :
// l'id doit être un entier compris entre 1 et le nombre de lignes (filter_var, slide XX)
$id = filter_var($idSaisi, FILTER_VALIDATE_INT, ["options" => ["min_range" => 1, "max_range" => $nombre]]);

// Structure conditionnelle if (slide XX) : id invalide -> message d'erreur et retour au formulaire
if ($id === false) {
    $_SESSION["erreur"] = "ID invalide : saisissez un numéro de ligne entre 1 et " . $nombre . ".";
    header("Location: formDelete.php");
    exit;
}

// Suppression de la ligne : le numéro affiché commence à 1, la position dans le tableau à 0, d'où - 1
// unset() supprime un élément du tableau (slide XX)
unset($_SESSION["persons"][$id - 1]);

// array_values() réindexe le tableau (0, 1, 2...) pour que la numérotation reste continue (slide XX)
$_SESSION["persons"] = array_values($_SESSION["persons"]);

// Redirection vers la page principale : header('Location: index.php')
header("Location: index.php");
exit;