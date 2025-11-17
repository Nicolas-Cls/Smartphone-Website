<?php
session_start();
if(isset($_SESSION["email"])){
	header('Location: profil1.php');
    exit();
}

if(isset($_POST["soumettre"])) {
    $email = $_POST["email"];
    $MDP = $_POST["MDP"];
    
    // Vérification des informations de connexion si le formulaire a été soumis
    if($email == $_COOKIE["email"] && $MDP == $_COOKIE["MDP"]) {
        $_SESSION["prenom"] = $_COOKIE["prenom"];
        $_SESSION["nom"] = $_COOKIE["nom"];
		header('location: profil1.php');
        
    } else {
        $erreur = "Adresse email ou mot de passe incorrect";
    }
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

<h2> Se connecter </h2> 
<form action='' method='POST'>
<?php if(isset($erreur)): ?>
    <p style="color: red"><?php echo $erreur; ?></p>
    <?php endif; ?> 
<fieldset>
<table>
<tr> 
<td> Adresse mail </td>
<td><input type='text' name='email' required /></td>
</tr>
<tr> 
<td> Mot de passe </td>
<td> <input type='password' name='MDP' required /></td>
</tr>
<tr>
<td> <input type='submit' name='soumettre' value='Connexion'/>
</form>
</fieldset>
</table>
Pas encore de compte ? <a href='inscription.php'>Créez en un</a> !

</div>
</div>
<?php
	include("footer.php");
	?>
</body>
</html>