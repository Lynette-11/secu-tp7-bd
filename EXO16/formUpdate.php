
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Modifier une personne</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div id="form_container">

    <form action="updatePerson.php" method="post">

        <div id="form_group">

            <div class="form_group">
                <label for="form_id" class="form_label">ID :</label>
                <input type="number" id="form_id" name="valId" class="form_field">
            </div>

            <div class="form_group">
                <label for="form_nom" class="form_label">Nom :</label>
                <input type="text" id="form_nom" name="valNom" class="form_field">
            </div>

            <div class="form_group">
                <label for="form_prenom" class="form_label">Prénom :</label>
                <input type="text" id="form_prenom" name="valPrenom" class="form_field">
            </div>

            <div class="form_group">
                <label for="form_points" class="form_label">Points :</label>
                <input type="number" id="form_points" name="valPoints" class="form_field">
            </div>

        </div>

        <div class="form_buttons">
            <button type="submit" class="btn btn-blue">Modifier</button>
            <a href="index.php" class="btn btn-blue">Annuler</a>
        </div>

    </form>

</div>

</body>
</html>