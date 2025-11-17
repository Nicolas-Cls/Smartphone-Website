<?php 
session_start();
if(isset($_SESSION['email'])) {
    $nom = $_SESSION['nom'];
    $prenom = $_SESSION['prenom'];
    $email = $_SESSION['email'];
    $sexe = $_SESSION['sexe'];
    $rue = $_SESSION['rue'];
    $numero = $_SESSION['numero'];
    $cp = $_SESSION['cp'];
    $ville = $_SESSION['ville'];
    $pays = $_SESSION['pays'];
    $newsletter = $_SESSION['newsletter'];
    $MDP = $_SESSION['MDP'];
} elseif(isset($_COOKIE['email'])) {
    $nom = $_COOKIE['nom'];
    $prenom = $_COOKIE['prenom'];
    $email = $_COOKIE['email'];
    $sexe = $_COOKIE['sexe'];
    $rue = $_COOKIE['rue'];
    $numero = $_COOKIE['numero'];
    $cp = $_COOKIE['cp'];
    $ville = $_COOKIE['ville'];
    $pays = $_COOKIE['pays'];
    $newsletter = $_COOKIE['newsletter'];
    $MDP = $_COOKIE['MDP'];
} else {
    header('Location: login.php');
    exit();
}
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

<?php
echo"
<h2> Mon profil </h2>
<fieldset> 
<table>
<tr> 
<td> Nom </td>
<td> $nom </td>
</tr>
<tr> 
<td> Prénom</td>
<td> $prenom </td>
</tr>
<tr>
<td>Sexe</td>
<td> $sexe </td>
</tr>
<tr>
<td> Rue </td>
<td> $rue </td>
</tr>
<tr>
<td> N° </td>
<td> $numero </td>
</tr>
<tr>
<td> Ville </td>
<td> $ville </td>
</tr>
<tr>
<td> Code postal </td>
<td> $cp </td>
</tr>
<tr>
<td> Pays </td>
<td> $pays </td>
</tr>
<tr>
<td> Adresse mail </td>
<td> $email </td>
</tr>
</fieldset>
</table>"
?>
</div>
</div>
<?php
	include("footer.php");
	?>
</body>
</html>