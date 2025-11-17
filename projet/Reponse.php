<!DOCTYPE html>
<html>
<head>
<title> Mega Phone </title>
<link rel="stylesheet" href="Css3.css">
</head> 
<body>
<header>
<div class="titre">
<h1> MEGA phone </h1>
</div>
</header>

<div class="menu">
<ul>
<li> <a href="index.php"> Accueil </a> </li>
<li> Nos téléphones fixes </li>
<li> Nos GSM </li>
<li> Nos smartphones </li>
<li> <a href="Concours.html"> Le grand jeu concours </a>  </li>
</ul>
</div>
<div class="contenu">
<?php

$Nom= $_POST["lenom"];
$Prenom= $_POST["leprenom"];
$Mail= $_POST["mail"];

if(isset($_POST["sexe"])){
$genre=$_POST["sexe"];
if($genre= "F" ) { echo "Mme" ;
} elseif ($genre= "M") echo "M" ;
elseif  ($genre= "NM") echo "";

}
echo "Merci d'avoir participé à l'enquète $genre $Prenom $Nom ! Nous vous contacterons sur l'adresse mail $Mail dans le cas où vous gagnez le grand jeu concours. 
Le tirage au sort aura lieu le 30/08/2023." ;


?>



</div>
<footer>
Contact: 12 Rue des technologies 4432 Ans | 0475 66 66 66 | mega@phone.be 
</footer>
</body>
</html>