
<?php

// slide 98 : Recuperer les valeurs du formulaire
$id = $_POST["valId"];
$nom = $_POST["valNom"];
$prenom = $_POST["valPrenom"];
$points = $_POST["valPoints"];

// slide 99 : Configuration de la connexion au SGBD
$host = "localhost";
$user = "root";
$password = "";
$dbname = "db_persons";
$port = 3306;

// slide 99 : Construction du DSN
$dsn = "mysql:host=".$host.";dbname=".$dbname.";port=".$port;

// slide 99 : Création de la connexion PDO
$pdo = new PDO($dsn, $user, $password);

// slide 99 : Construire la requete parametree UPDATE
$sql = "UPDATE PERSON
        SET nom = :nom, prenom = :prenom, points = :points
        WHERE id = :id";

$stmt = $pdo->prepare($sql);

// slide 99 : Exécution de la requete
$stmt->execute([
    "id" => $id,
    "nom" => $nom,
    "prenom" => $prenom,
    "points" => $points
]);

// TP7, page 37 : Redirection apres la mise a jour
header("Location: index.php");
exit();

?>