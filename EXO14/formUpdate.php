<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Document</title>
</head>
<body>
  <form action="updatePerson.php" method="post">

    <label for="id">ID:</label>
    <input type="number" id="form_id" name="valid"><br><br>

    <label for="nom">Nom:</label>
    <input type="text" id="form_nom" name="valnom"><br><br>

    <label for="prenom">Prénom:</label>
    <input type="text" id="form_prenom" name="valprenom"><br><br>

    <label for="points">Points:</label>
    <input type="number" id="form_points" name="valpoints"><br><br>
    
    <div>
      <button type="submit" class="btn">Edit</button>
    </div>
  
</body>
</html>