<?php
//recuperer les valeur des formulaire 
//slide 98
$id = $_POST['valid'];
$nom = $_POST['valnom'];
$prenom = $_POST['valprenom'];
$points = $_POST['valprenom'];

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

// Préparer la requête SQL pour updater les données dans la table "person"
//slide 98
$sql = "UPDATE PERSONS SET nom=:nom , prenom=:prenom , points=:points WHERE id=:id " ;
$stmt = $pdo->prepare($sql); 

//Execution de la requete 
//slide 98
$stmt->execute(["id"=>$id , "nom"=>$nom , "prenom"=>$prenom , "points"=>$points]);

//slide 98
header('Location: PERSONS.php');
exit;
?>