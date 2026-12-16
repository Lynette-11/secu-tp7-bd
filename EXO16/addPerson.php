<?php 
//Recuperer les valeurs du formulaire slide 90-93
$nom = $_POST['valnom'];
$prenom = $_POST['valprenom'];
$points = $_POST['valpoints'];

// Configuration de la connexion au SGBD slide 91
$host     = "localhost";
$user     = "root";
$password = "";
$dbname   = "db_persons";
$port     = 3306;

// Data Source Name (DSN) 91
$dsn = "mysql:host=".$host.";dbname=".$dbname.";port=".$port;

// Création d'une instance de la classe PDO avec la configuration définie slide 91
$pdo = new PDO($dsn, $user, $password);

//construire la requete parametree
$sql = "INSERT INTO PERSON (nom, prenom, points) VALUES (:nom, :prenom, :points)";
$stmt = $pdo->prepare($sql);

// Construction de la requête qu on prévoit d éxécuter slide  91
$stmt ->execute(["nom" => $nom, "prenom" => $prenom, "points" => $points]);

//message d'information slide 92
echo "Ligne ajoutée avec succès !<br>";
echo $nom."<br>";
echo $prenom."<br>";
echo $points."<br>";

header('Location: index.php');
exit;

?>