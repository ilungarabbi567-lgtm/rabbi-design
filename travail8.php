<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Liste des etudiants</title>
    <link rel="stylesheet" type="text/css" href="bootstrap-4.4.1-dist/css/bootstrap.min.css">
    <style>@media print{.no-print
                       {display: none;
        }
    }
</style>
</head>
<body>

<div class="container">
    <div class="col-md-4 offset-4" style="margin-top:100px">
        <form method="POST">
        </form>
    </div>
</div>

<?php

$con = mysqli_connect('localhost','root','','mabase');

if (!$con) {
    die("Probleme de connexion : " . mysqli_connect_error());
}

echo "<center><table border=\"3\">";
echo "<tr>";
echo "<td>Numero</td>";
echo "<td>Nom</td>";
echo "<td>Prenom</td>";
echo "<td>Age</td>";
echo "<td colspan='3'class='no-print'><center>Controle</center></td>";
echo "</tr>";
$sql = "SELECT * FROM client";
$res = mysqli_query($con, $sql);
while ($row = mysqli_fetch_assoc($res))
     {
    echo "<tr>";
    echo "<td>".$row['id']."</td>";
    echo "<td>".$row['nom']."</td>";
    echo "<td>".$row['prenom']."</td>";
    echo "<td>".$row['age']."</td>";
    echo "<td class='no-print'><a href='travail9.php?action=supprimer&id=".$row['id']."'class='btn btn-danger'>Supprimer</a></td>";
    echo "<td class='no-print'><a href='travail9.php?action=modifier&id=".$row['id']."'class='btn btn-success'>Modifier</a></td>";
     echo "<td class='no-print'><a href='travail9.php?action=imprimer&id=".$row['id']."'class='btn btn-success'>imprimer</a></td>";
    echo "</tr>";
}
mysqli_close($con);
echo "</table><br><br>";
echo "<button onclick='window.print()'class='no-print'> imprimer la liste </button><br><br>";
echo "<a href='travail6.php' class='btn btn-secondary no-print'>Retour</a><br><br>";
?>