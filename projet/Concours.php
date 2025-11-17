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

<h3> <b> Répondez a ce sondage et tentez de gagner un AilPhone 58 ! </b> </h3> <br />

<form action="Reponse1.php"  method="GET">

Genre: <br />
<input type="radio" name="sexe" value="F" required /> Femme
<input type="radio" name="sexe" value="M" required /> Homme
<input type="radio" name="sexe" value="NM" required /> Non mentionné 
<br />
<b> Nom: </b> <input type="text" name="lenom" required /><br />
<b> Prénom: </b> <input type="text" name="leprenom" required /><br />
<b> E-mail: </b> <input type="text" name="mail" required /><br />
<b> Age: </b> <input type="number" name="age" min="0" max="100" required /> </b> <br />
J'accepte de recevoir la Newsletter de MEGA phone  <input type="checkbox" name="Promo" /> <br />
Comment préférez-vous acheter vos articles high-tech ?
<input type="radio" name="achat" value="En magasin" required /> En magasin
<input type="radio" name="achat" value="En ligne" required /> En ligne <br />

<br />

Pourquoi ? <br />
<textarea id="message" name="Reponse" required > </textarea> <br />
<input type="submit" value="soumettre votre réponse"/> <br/>



</form>
</div>
<?php
	include("footer.php");
	?>
</body>
</html>