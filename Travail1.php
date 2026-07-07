<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
<form method="POST">
<center>
<input type="text"name="t1"placeholder="saisir nom ici"><br><br>
<input type="submit"name= "afficher" value="afficher"><br><br>
<button>
  <a href="Travail2.php">suivant </a>
  </button>
  </Center>
</form>

</body>
</html>
<?php
if (isset($_POST['afficher'])) {
    $a=$_POST['t1'];
    echo "<h3><center>le nom est $a</h3></center>";
}
?>  