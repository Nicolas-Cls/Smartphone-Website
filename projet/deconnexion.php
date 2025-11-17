<?php
	session_start();


	unset($_SESSION['nom']);
    unset($_SESSION['prenom']);
    unset($_SESSION['email']);
    unset($_SESSION['sexe']);
    unset($_SESSION['rue']);
    unset($_SESSION['numero']);
    unset($_SESSION['cp']);
    unset($_SESSION['ville']);
    unset($_SESSION['pays']);
    unset($_SESSION['newsletter']);
    unset($_SESSION['MDP']);

?>

<!DOCTYPE html>
<html>
<head> 
<meta charset="utf-8">
<title> Login </title>
<link rel="stylesheet" href="Css3.css">
</head>
<body>
<?php
	include("header.php");
	?>
	
<?php
	include("menu.php");
	?>
<?php
	include("styleinscription.php");
	?>
<div class="contenu">
<div class="form-container">
<h2> Déconnexion </h2>
<fieldset>
<table>
<tr>
<td> Déconnexion réussie ! </td>
</tr>
<tr> 
<td> A très bientôt chez Megaphone !</td>
</tr>
</table>
</fieldset>
</div>
</div>
<?php
	include("footer.php");
	?>
</body>
</html>