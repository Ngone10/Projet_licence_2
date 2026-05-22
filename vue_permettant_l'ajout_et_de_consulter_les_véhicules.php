<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>

    <style>
      body{
	margin:0px;
	padding: 0px;
	background-image: url(image/img.jpeg);
}
table {
	background-color: white;
	border-collapse: collapse;
	margin-bottom: 20px;
}
 table, tr,td{
	padding: 10px;
  width: 40%;
  background-color: white;
	border: solid black;
  margin-left: 732px;
  margin-top: -369px;
}
form{
        width: 40%;
        margin-left: 104px;
        margin-top: 140px;
        color: #7fff00;
        padding: 10px;
        border: solid black;
      }

.bouton{
	width: 150px;
	height: 25px;
	font-size: 17px;
	background-color: #7fff00;
}
h1,h2{
  color: #7fff00;
}
    </style>


</head>
<body>
<form action="vue_permettant_l'ajout_et_de_consulter_les_véhicules.php" method="POST" align="center">
    <h1> <u> Enrigistrement de vehicule</u></h1>
    
    <input type="text" name="marque" placeholder="Entrez la marque" required><br><br>
    <input type="text" name="model" placeholder="Entrez le model" required><br><br>
    <input type="text" name="couleur" placeholder="Entrez la couleur" required><br><br>
    <input type="text" name="matricule" placeholder="Entrez la  matricule" required ><br><br>
    <input type="submit"  value="Enrigistrer" name="envoyer" class="bouton"><br><br>

</form>





<?php

if(isset($_POST["envoyer"])){


  $marque= $_POST["marque"];
  $model= $_POST["model"];
  $couleur= $_POST["couleur"];
  $matricule= $_POST["matricule"]; 


echo '
<table  align="center">
<tr>
    <td>Marque</td>
    <td>Model</td>
    <td>Couleur</td>
    <td>Matricule</td>
</tr>';   


mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
$mysqli = new mysqli("localhost", "root", "", "location_voitur");
$mysqli->query("insert into voiture(marque,model,couleur,matricule) values('$marque','$model','$couleur','$matricule')");

 $resultat=$mysqli->query("select *from voiture");
  
while($row=$resultat->fetch_assoc()){

   echo '<tr>
  
   <td>'. $row['marque']  .'</td>
    <td>   '. $row['model'] .'</td>
    <td> '. $row['couleur'] .'</td>
    <td> '. $row['matricule']  .'</td>'; 
  
  }
}
?>

</tr>




</table>

   



    
</body>
</html>