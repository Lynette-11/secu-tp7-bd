<?php
//recuperation des valeurs entrer 
$nom = $_POST['valnom'];
$prenom = $_POST['valprenom'];
$points = $_POST['valpoints'];

//configuration de la connexion au SGBD
$host     = "localhost";
$user     = "root";
$password = "";
$dbname   = "db_persons";
$port     = 3306;

// Data Source Name (DSN)
$dsn = "mysql:host=".$host.";dbname=".$dbname.";port=".$port;

// Création d'une instance de la classe PDO
$pdo = new PDO($dsn, $user, $password);

// Préparer la requête SQL pour insérer les données dans la table "person"
$sql = "INSERT INTO person (nom, prenom, points) VALUES (:nom, :prenom, :points)";
$stmt = $pdo->prepare($sql); 

//execution de la requete avec les valeurs entrer par l'utilisateur
$stmt->execute(['nom' => $nom, 'prenom' => $prenom, 'points' => $points]);
echo "Personne ajoutée avec succès !";
echo $nom;
echo $prenom;
echo $points;