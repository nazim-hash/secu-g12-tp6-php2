<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>add student</title>
  <style>
    body {
      width: 100%;
      display: flex;
      align-items: center;
      flex-direction: column;
    }
    form {
      display: flex;
      align-items: left;
      flex-direction: column;
      gap: 10px;
      margin-bottom: 10px;
    }
    form .form_field {
      padding: 8px;
      border: 1px solid #ccc;
      border-radius: 4px;
    }
    form .form_label {
      font-size: 16px;
      font-weight: 600;
    }
    .cancel_link,
    input[type="submit"] {
      padding: 4px 8px;
      border: 1px solid #767676;
      border-radius: 3px;
      background: #efefef;
      color: #000;
      text-decoration: none;
      font-size: 13.33px;
    }
  </style>
</head>
<body>

  <form action="addPerson.php" method="POST">
    <div class="form_group">
      <label class="form_label" for="form_nom">Last Name:</label><br/>
      <input type="text" id="form_nom" class="form_field" name="nom" required>
    </div>
    <div class="form_group">
      <label class="form_label" for="form_prenom">First Name:</label><br/>
      <input type="text" id="form_prenom" class="form_field" name="prenom" required>
    </div>
    <div class="form_group">
      <label class="form_label" for="form_points">Points:</label><br/>
      <input type="number" id="form_points" class="form_field" name="points" required>
    </div>

    <div class="buttons">
      <input type="submit" name="add" value="Add">
      <a href="index.php" class="cancel_link">Annuler</a>
    </div>
  </form>

</body>
</html>