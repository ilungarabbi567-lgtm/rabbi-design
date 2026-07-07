<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" type="text/css"href="bootstrap-4.4.1-dist/css/bootstrap.min.css">
</head>
<body>
<div class="container">
    <div class="row">
        <div class="col-md-6 offset-3"style="margin-top:120px;">
        <form method="POST">
            <div class="card">
            <div class="card-header bg-danger">
                <div class="card-title"><center><h3><font color="yellow"><marquee>la somme de deux nombres</marquee></font></h3></center></div>
</div>
    <div class="card-body">
    <form method="POST">
    <center>
    <input type="number"name="N1" id="a"placeholder="saisir le nombre1" class="form-control"><br><br>
    <input type="number"name="N2" id="b"placeholder="saisir le nombre2" class="form-controle"><br><br>
    <input type="submit" name="calculer" value="calculer" class="btn btn-primary">
    <button class="btn btn-success"><a href="Travail2.php">retour</a></button>
        <button class="btn btn-warning"><a href="travail4.php">suivant</a><button>
</center>
</div>
</div>
</form>
</div>
</div>
</div>
</body>
</html>
<?php
if(isset($_POST['calculer'])) {
$a=$_POST['N1'];
$b=$_POST['N2'];
$y= $a + $b;
echo"<h3><center> la somme est $y </center><h3>";
}
?>  