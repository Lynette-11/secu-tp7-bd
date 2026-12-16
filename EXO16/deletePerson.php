
<?php

// slide 103 : Recuperer l'ID envoye par le formulaire
$id = $_POST["valId"];

// slide 103 : Configuration de la connexion au SGBD
$host = "localhost";
$user = "root";
$password = "";
$dbname = "db_persons";
$port = 3306;

// slide 103 : Construction du DSN
$dsn = "mysql:host=".$host.";dbname=".$dbname.";port=".$port;

// slide 103 : Création de la connexion PDO
$pdo = new PDO($dsn, $user, $password);

// slide 103 : Construire la requete parametree DELETE
$sql = "DELETE FROM PERSON WHERE id = :id";
$stmt = $pdo->prepare($sql);

// slide 103 : Execution de la requete
$stmt->execute(["id" => $id]);

header("Location: index.php");
exit();

?>