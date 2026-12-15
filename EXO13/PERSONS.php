<?php
// Configuration de la connexion au SGBD slide ()
$host     = "localhost";
$user     = "root";
$password = "";
$dbname   = "db_persons";
$port     = 3306;

// Data Source Name (DSN)
$dsn = "mysql:host=".$host.";dbname=".$dbname.";port=".$port;

// Création d'une instance de la classe PDO
$pdo = new PDO($dsn, $user, $password);

// Construire la requête
$stmt = $pdo->query("SELECT * FROM person");

?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Persons</title>
</head>
<body>
    <h1>Result:</h1>
    <table border="1">
    <?php
    // Récupérer et afficher les résultats
    while($row = $stmt->fetch(PDO::FETCH_ASSOC)){
    ?>
        <tr>
            <td><?php echo $row['id']?></td>
            <td><?php echo $row['nom']?></td>
            <td><?php echo $row['prenom']?></td>
            <td><?php echo $row['points']?></td>
        </tr>
    <?php
    }
    ?>
    </table>
</body>
</html>
