<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" type="text/css"href="bootstrap-4.4.1-dist/css/bootstrap.min.css">   
</head>
<body>
<form method="POST">
    <center>
        <input type="number" name="N1" id="a"placeholder="saisir nombre" class="form-control"><br><br>
        <input type="number" name="N2" id="b"placeholder="saisir nombre" class="form-control"><br><br>
        <input type="submit" name="verifier" value="verifier" class="btn btn-primary">
        <button class="btn btn-success"><a href="travail3.php">retour</a></button>
</center>
</form>
</body>
</html>
<?php
if(isset($_POST['verifier'])) {
$a=$_POST['N1'];
$b=$_POST['N2'];
if($a>$b){
echo"<h3><center>le nombre superieur est $a</center></h3>";
} elseif($a<$b)
{
echo"<h3><center>le nombre superieur est $b</center></h3>";
} else
{
    echo"<h3><center>les deux nombres sont egaux</center></h3>"; 
}
         }
?>      