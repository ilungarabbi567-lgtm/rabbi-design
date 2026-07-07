<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width= initial-scale=1.0">
    <title>Document</title>
</head>
<body><form method="POST">

  <center>
  <input type="texte"name="t2"placeholder ="saisir post nom ici"><br><br>
  <input type="texte"name="t3"placeholder ="saisir post nom ici"><br><br>
  <input type="submit"name="afficher" value="afficher">
  <button class="btn btn-success"><a href="Travail1.php">retour</a></button>
        <button class="btn btn-warning"><a href="travail3.php">suivant</a><button>
  </center>
  </from>
</body>
</html>
<?php
if(isset($_POST['afficher'])) {
    $a= $_POST['t2'];
    echo"<h3><center>le nom est $a</h3></center>";
}

if(isset($_POST ['afficher'])) {
    $a= $_POST ['t3'];
    echo"<h3><center>le prenom est $a</h3></center>";
}
?>  