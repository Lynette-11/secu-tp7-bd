<?php
//recuperer les valeur des formulaire 
$id = $_POST['valid'];
$nom = $_POST['valnom'];
$prenom = $_POST['valprenom'];
$points = $_POST['valprenom'];

//configuration de la connexion SGBD
$host     = "localhost";
$user     = "root";
$password = "";
$dbname   = "db_persons";
$port     = 3306;

// Data Source Name (DSN)
$dsn = "mysql:host=".$host.";dbname=".$dbname.";port=".$port;

// Création d'une instance de la classe PDO
$pdo = new PDO($dsn, $user, $password);

// Préparer la requête SQL pour updater les données dans la table "person"
$sql = "UPDATE PERSONS SET nom=:nom , prenom=:prenom , points=:points WHERE id=:id " ;
$stmt = $pdo->prepare($sql); 

//Execution de la requete 
$stmt->execute(["id"=>$id , "nom"=>$nom , "prenom"=>$prenom , "points"=>$points]);

header('Location: PERSONS.php');
exit;
?>