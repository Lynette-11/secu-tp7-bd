<?php
//slide 103
$id = $_POST["valid"];


//configuration de la connexion SGBD
//slide 80
$host     = "localhost";
$user     = "root";
$password = "";
$dbname   = "db_persons";
$port     = 3306;

// Data Source Name (DSN)
//slide 80
$dsn = "mysql:host=".$host.";dbname=".$dbname.";port=".$port;

// Création d'une instance de la classe PDO
//slide 82
$pdo = new PDO($dsn, $user, $password);

//la requete
//slide 103
$sql = "DELETE FROM PERSON WHERE id=:id";
$stmt = $pdo->prepare($sql);

//execution de la requet
//slide 103
$stmt->execute(["id"=>$id]);

header ('Location: PERSONS.php');
exit;
?>