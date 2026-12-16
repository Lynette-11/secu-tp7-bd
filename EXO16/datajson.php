<?php
// Connexion à la base de données
$host = "localhost";
$user = "root";
$password = "";
$dbname = "db_persons";
$port = 3306;

$dsn = "mysql:host=".$host.";dbname=".$dbname.";port=".$port;
$pdo = new PDO($dsn, $user, $password);

// Récupération des personnes depuis la base de données
$stmt = $pdo->query("SELECT * FROM person");
$persons = $stmt->fetchAll(PDO::FETCH_ASSOC);

$lignes = count($persons);

$points = 0;
foreach ($persons as $person) {
    $points = $points + $person['points'];
}

$json = json_encode(
    array('data' => $persons, 'lignes' => $lignes, 'points' => $points),
    JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE
);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Console Tableau (JSON)</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div id="table_container">
    <div class="json-box"><?php echo htmlspecialchars($json); ?></div>
    <div class="controls">
        <a href="index.php" class="btn btn-blue">Retour</a>
    </div>
</div>
</body>
</html>
