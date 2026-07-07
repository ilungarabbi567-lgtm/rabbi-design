<?php
$con = mysqli_connect('sql104.infinityfree.com','if0_42238264','KAlonji10','if0_42238264_mabase');

if (!$con) {
    die("Probleme de connexion : " . mysqli_connect_error());
}
if(isset($_GET['id']) && isset($_GET['action']))
{
    $id = $_GET['id'];
    $action = $_GET['action'];

    if($action=="supprimer")
    {
        mysqli_query($con,"DELETE FROM client WHERE id=$id");
        header("Location: travail8.php");
    }
if($action=="imprimer")
{
    $res = mysqli_query($con,"SELECT * FROM client WHERE id=$id");
    $row = mysqli_fetch_assoc($res);

    echo "<h2>Fiche Client</h2>";
    echo "Numero : ".$row['id']."<br>";
    echo "Nom : ".$row['nom']."<br>";
    echo "Prenom : ".$row['prenom']."<br>";
    echo "Age : ".$row['age']."<br>";
    
    echo "<script>
            window.print();
          </script>";
}
   if($action=="modifier")
{
    $res = mysqli_query($con,"SELECT * FROM client WHERE id=$id");
    $row = mysqli_fetch_assoc($res);

    echo "<form method='post'>";
    echo "Nom : <input type='text' name='nom' value='".$row['nom']."'><br><br>";
    echo "Prenom : <input type='text' name='prenom' value='".$row['prenom']."'><br><br>";
    echo "Age : <input type='text' name='age' value='".$row['age']."'><br><br>";
    echo "<input type='submit' name='modifier' value='Enregistrer'>";
    echo "</form>";
}
if(isset($_POST['modifier']))
{
    $nom = $_POST['nom'];
    $prenom = $_POST['prenom'];
    $age = $_POST['age'];

    mysqli_query($con,
    "UPDATE client
     SET nom='$nom',
         prenom='$prenom',
         age='$age'
     WHERE id=$id");

    header("Location: travail8.php");
    exit();
}
}
?>