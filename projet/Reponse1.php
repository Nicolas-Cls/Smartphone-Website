<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8">
<title> Mega Phone </title>
<link rel="stylesheet" href="Css3.css">
</head> 
<body>

<?php
	include("header.php");
	?>

<?php
	include("menu.php");
	?>
	
<div class="contenu">

<h2> Le grand jeu concours  </h2>

<?php

$Nom= $_GET["lenom"];
$Prenom= $_GET["leprenom"];
$Mail= $_GET["mail"];

// cette partie n'est pas très utile mais je prépare déjà la suite 

echo "<p> Merci d'avoir participé à l'enquète $Prenom $Nom ! Nous vous contacterons sur l'adresse mail $Mail dans le cas où vous gagnez le grand jeu concours. 
Le tirage au sort aura lieu le 30/08/2023. </p>" ;


?>



</div>
<?php
	include("footer.php");
	?>
</body>
</html>