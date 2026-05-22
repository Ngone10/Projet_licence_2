
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Vue permettant de consulter ses locations</title>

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



}
form{
        width: 20%;
        margin-left: 104px;
        margin-top: 32px;
        color: #7fff00;
        border: solid black;
        margin: 0px auto;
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

<?php
           
        ?>


    <h1 align="center"> <u>  Consulter les locations </u></h1>






<?php

if(isset($_POST["envoyer"])){
 
  $nom= $_POST["nom"];
  $prenom= $_POST["prenom"];
  $adresse= $_POST["adresse"];
  $nin= $_POST["nin"]; 
  $genre= $_POST["genre"];
  $telephone=$_POST["telephone"];
  $marquedevehicule=$_POST["marquedevehicule"];
  $datededebut= $_POST["datededebut"];
  $datedefin= $_POST["datedefin"];
  $montantapayer= $_POST["montantapayer"];

  mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
  $mysqli = new mysqli("localhost", "root", "", "location_voitur");

    $mysqli->query("insert into location (nom,prenom,adresse,nin,genre,marque,telephone,date_debut,date_fin,montantApayer)
     values('$nom','$prenom', '$adresse', $nin,'$genre', '$marquedevehicule',$telephone,'$datededebut','$datedefin',$montantapayer)");


    $resultat=$mysqli->query("select * from location");

    

    echo '<table align="center">
          <tr>
             
              <td>Nom</td>
              <td>Prenom</td>
              <td>Adresse</td>
              <td>NIN</td>
              <td>Genre</td>
              <td>Marque de vehicule</td>
              <td>telephone</td>
              <td>Date de début</td>
              <td> Date de fin</td>
              <td> Montant à payer</td>
          </tr>';

          while($row=$resultat->fetch_assoc()){
    echo '<tr>
              <td>'.  $row['nom'] .'</td>
              <td>   '.$row['prenom'] .'</td>
              <td> '. $row['adresse'] .'</td>
              <td> '. $row['nin'] .'</td>
              <td> '. $row['genre']  .'</td>
              <td> '. $row['marque'] .'</td>
              <td> '. $row['telephone'] .'</td>
              <td> '. $row['date_debut'] .'</td>
              <td> '. $row['date_fin'] .'</td>
              <td> '. $row['montantApayer'] .'</td>';  



      
  }

}



  




?>

</tr>


</table>

<p>

   
<a href="vue_permettant_d'enregistrer_les_locations.php"> Précedent </a>


</p>

    
</body>
</html>