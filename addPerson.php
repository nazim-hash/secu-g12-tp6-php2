<?php
    session_start(); // start/resume the session to store data

    // Direct visit (POST) -> go to the form
    if ($_SERVER["REQUEST_METHOD"] !== "POST") { // if the page was not opened by a POST form
        header("Location: formAdd.php"); // send the user to the add form
        exit(); // stop the script after redirecting
    }

    $nom = trim($_POST['nom'] ?? ''); // get the last name and remove surrounding spaces
    $prenom = trim($_POST['prenom'] ?? ''); // get the first name and remove surrounding spaces
    $points = filter_var($_POST['points'] ?? '', FILTER_VALIDATE_INT); // validate points as an integer (false if invalid)

    $_SESSION['personnes'] ??= []; // create the people list if it doesn't exist yet
    $_SESSION['next_id']   ??= 1; // start the id counter at 1 if not set

    $_SESSION['personnes'][] = [ // append a new person to the list
        'id'     => $_SESSION['next_id']++, // give the current id, then increment the counter
        'nom'    => $nom, // last name
        'prenom' => $prenom, // first name
        'points' => $points, // points (integer)
    ];

    header("Location: index.php"); // go to the main table page
    exit(); // stop the script
?>