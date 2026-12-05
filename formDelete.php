<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>delete student</title>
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
        .error { color: #c0392b; font-weight: 600; }
        .cancel_link,
        button {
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
    <form action="deletePerson.php" method="POST">
        <label class="form_label" for="form_Id">ID:</label>
        <input type="number" id="form_ID" name="id" class="form_field" min="1" required>

        <div>
            <button type="submit">delete</button>
            <a href="index.php" class="cancel_link">Annuler</a>
        </div>
    </form>
</body>
</html>