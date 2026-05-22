<!DOCTYPE html>
<html lang="en">
<head>

    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>.</title>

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
        width: 25%;
        margin-left: 104px;
        margin-top: -16px;
        color: #7fff00;
        padding: -5px;
        border: solid black;
        
      }

.bouton{
	width: 150px;
	height: 25px;
	font-size: 17px;
	background-color: #7fff00;
}
input,select{
  padding: 5px;
}
     </style>


</head>
<body>
<form action="vue_permettant_de_consulter_ses_locations.php" method="POST" align="center">
    <h2 align="center"> <u> Les locations de véhicules </u></h2>
    <input type="text" name="prenom" placeholder="Prénom" required><br><br>
    <input type="text" name="nom" placeholder="Nom" required ><br><br>
    <select name="genre" id="">
        <option value="" disabled selected> Choisi votre Genre </option>
        <option value="Masculin">Masculin</option>
        <option value="Féminin">Féminin</option>
    </select> <br><br>
    <input type="text" name="adresse" placeholder="Adresse" required><br><br>
    <input type="number" name="nin" placeholder="NIN" required><br><br>
    <input type="text" name="marquedevehicule" placeholder="Marque de véhicule" required><br><br>
    <input type="number" name="telephone" placeholder="telephone" required><br><br>
    
    <label for=""> <u> Date de début</u> </label><br><br>
    <input type="date" name="datededebut" placeholder="Date de début" required ><br><br>
    <label for=""> <u>Date de fin</u>   </label><br><br>
    <input type="date" name="datedefin" placeholder="Date de fin" required><br><br>
    <input type="number" name="montantapayer" placeholder="Montant total à payer" required><br><br>
   
    <input type="submit"  value="Enrigistrer" name="envoyer" class="bouton"><br><br>

</form>

   



    
</body>
</html>