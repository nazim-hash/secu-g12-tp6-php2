<?php
    session_start(); // start/resume the session to read stored data

    // Clear the session list
    if (isset($_GET['action']) && $_GET['action'] === 'annuler') { // if the URL has ?action=annuler
        unset($_SESSION['personnes'], $_SESSION['next_id']); // delete the list and the id counter
        header("Location: index.php"); // reload the page without the parameter
        exit(); // stop the script after redirecting
    }

    $personnes = $_SESSION['personnes'] ?? []; // get the people list, or an empty array

    // Compute summary values server-side
    $totalLines  = count($personnes); // number of rows
    $totalPoints = array_sum(array_column($personnes, 'points')); // sum of all the points
?>
<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>php test</title>
        <script src="script.js" defer></script>
        <link rel="stylesheet" href="style.css">
    </head>
    <body>
        <div class="table_container">
            <table>
                <thead>
                    <tr>
                        <th>N</th>
                        <th>First Name</th>
                        <th>Last Name</th>
                        <th>Points</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($personnes as $p): /* loop over each person */ ?>
                    <tr>
                        <td class="col_number"><?= htmlspecialchars($p['id']) /* print the id (escaped) */ ?></td>
                        <td class="col_text"><?= htmlspecialchars($p['prenom']) /* print the first name (escaped) */ ?></td>
                        <td class="col_text"><?= htmlspecialchars($p['nom']) /* print the last name (escaped) */ ?></td>
                        <td class="col_number"><?= htmlspecialchars($p['points']) /* print the points (escaped) */ ?></td>
                    </tr>
                    <?php endforeach; /* end of the people loop */ ?>
                </tbody>
            </table>

            <div id="container_summary">
                <p id="p1"><?= $totalLines /* print the number of lines */ ?> line(s)</p>
                <p id="p2"></p>
                <p id="p3">Total points(s) = <?= $totalPoints /* print the total points */ ?></p>
            </div>

            <div class="buttons">
                <input type="button" value="view on console" id="onConsole">

                <form action="formAdd.php" method="get">
                    <button id="add_btn" type="submit">Add</button>
                </form>

                <form action="formDelete.php" method="post">
                    <?php if (!empty($personnes)): /* if the list has people */ ?>
                        <input type="submit" name="ids" value="delete selected" id="delete">
                    <?php else: /* if the list is empty */ ?>
                        <input type="submit" name="ids" value="delete selected" id="delete" disabled>
                    <?php endif; /* end of the list check */ ?>
                </form>
            </div>
        </div>
    </body>

    <script>
        document.getElementById("onConsole").addEventListener("click", () => {
            fetch("dataJson.php")
                .then(res => res.json())
                .then(data => console.log("data:", data));
        });
    </script>
</html>