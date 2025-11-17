<?php
session_start();
if(isset($_POST[""]




<!DOCTYPE html>
<html>
<head> 
<meta charset="utf-8">
<title> Mon profil </title>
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




<form action="" method="POST">
<fieldset>
<table>
<tr> 
<td> Nom </td>
<td><input type="text" name="nom" required /></td>
</tr>
<tr> 
<td> Prénom</td>
<td> <input type="text" name="prenom" required /></td>
</tr>
<tr>
<td>Sexe</td>
<td>Homme<input type="radio" name="sexeI" value="homme" required />
    Femme<input type="radio" name="sexeI" value="femme" required />
    Autre<input type="radio" name="sexeI" value="Autre" required /></td>
</tr>
<tr>
<td> Rue </td>
<td> <input type="text" name="rue" required /> </td>
</tr>
<tr>
<td> N° </td>
<td> <input type="text" name="numero" required /> </td>
</tr>
<tr>
<td> Ville </td>
<td> <input type="text" name="ville" required /> </td>
</tr>
<tr>
<td> Code postal </td>
<td> <input type="text" name="cp" required /> </td>
</tr>
<tr>
<td> Pays </td>
<td><select name="pays" required>
<option value="Allemagne" > Allemagne </option>
<option value="Belgique" selected="selected"> Belgique </option>
<option value="France" > France </option>
<option value="Luxembourg" > Luxembourg </option>
<option value="Pays-Bas" > Pays-Bas </option>
</td>
</tr>
<tr>
<td> Adresse mail </td>
<td> <input type="text" name="email" required /> </td>
</tr>
<tr>
<td> Mot de passe </td>
<td> <input type="password" name="MDP" required /> </td>
</tr>
<tr>
<td> Confirmer mot de passe </td>
<td> <input type="password" name="MDP2" required /> </td>
</tr>
<tr>
<td> J'accepte que MegaPhone utilise mes données à des fins publicitaires </td>
<td> <input type="checkbox" name="Données" required /> </td>
</tr>
<tr>
<td> S'inscrire à notre Newsletter </td>
<td> <input type="checkbox" name="Newsletter" /> </td>
</tr>
<tr>
<td></td>
<td><input type="submit" name="inscription" value="S'inscrire" /></td>
</tr>
</table>
</fieldset>
</table>
</div>
</div>
<?php
	include("footer.php");
	?>
</body>
</html>