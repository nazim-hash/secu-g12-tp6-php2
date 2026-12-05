<?php
    session_start(); // start/resume the session to access the list

    if ($_SERVER["REQUEST_METHOD"] !== "POST") { // if the page was not opened by a POST form
        header("Location: formDelete.php"); // send the user to the delete form
        exit(); // stop the script after redirecting
    }

    $id = filter_var($_POST['id'] ?? '', FILTER_VALIDATE_INT); // validate the submitted id as an integer (false if invalid)

    if ($id !== false) { // only continue if the id is valid
        // 1. remove the person
        $personnes = array_values(array_filter( // keep only the people to keep, then reindex the array
            $_SESSION['personnes'] ?? [], // the current list (or empty array)
            fn($person) => $person['id'] !== $id // keep everyone whose id is different from the one to delete
        ));

        // 2. renumber: 1, 2, 3, ...
        foreach ($personnes as $i => &$person) { // loop by reference so we can modify each person
            $person['id'] = $i + 1; // assign new sequential id starting at 1
        }
        unset($person); // important after a foreach by reference

        // 3. save and reset the counter
        $_SESSION['personnes'] = $personnes; // save the updated list in the session
        $_SESSION['next_id']   = count($personnes) + 1; // next id = number of people + 1
    }

    header("Location: index.php"); // go back to the main page
    exit();