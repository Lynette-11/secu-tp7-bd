<?php
// Connexion à la base de données
$host = "localhost";
$user = "root";
$password = "";
$dbname = "db_persons";
$port = 3306;

$dsn = "mysql:host=".$host.";dbname=".$dbname.";port=".$port;
$pdo = new PDO($dsn, $user, $password);

// Récupération des personnes depuis la table PERSON
$stmt = $pdo->query("SELECT * FROM PERSON");
$persons = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Initialisation des variables
$sum = 0;
$i = 0;

?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Gestion des personnes</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div id="table_container">

    <table>
        <tr>
            <th>N°</th>
            <th>Nom</th>
            <th>Prénom</th>
            <th>Points</th>
        </tr>

        <?php
        foreach ($persons as $info) {
            $i++;
            $nom = $info['nom'];
            $prenom = $info['prenom'];
            $points = $info['points'];

            $sum = $sum + $points;
        ?>
        <tr class="row">
            <td class="col_number"><?php echo $i; ?></td>
            <td class="col_text"><?php echo $nom; ?></td>
            <td class="col_text"><?php echo $prenom; ?></td>
            <td class="col_number"><?php echo $points; ?></td>
        </tr>
        <?php } ?>
    </table>

    <!-- Résumé sous le tableau -->
    <div id="container_summary">
        <p id="p1"><?php echo $i; ?> ligne(s)</p>
        <p id="p3">Total points : <?php echo $sum; ?></p>
    </div>

    <!-- Boutons -->
    <div id="container_btn">

        <a href="dataJson.php" target="_blank" class="btn btn-console">
          Console Tableau
       </a>

        <form action="formDelete.php" method="POST">
            <button type="submit" class="btn btn-delete">Supprimer</button>
        </form>

        <form action="formUpdate.php" method="POST">
            <button type="submit" class="btn btn-blue">Modifier</button>
        </form>

        <form action="formAdd.php" method="POST">
            <button type="submit" class="btn btn-add">Ajouter</button>
        </form>

    </div>

</div>

</body>
</html>