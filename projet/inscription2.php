<?php
session_start();

if(isset($_POST["inscription"])){
	$MDP=$_POST["MDP"];
	$MDP2=$_POST["MDP2"];
	if($MDP == $MDP2){
		$nom=$_POST["nom"];
		$prenom=$_POST["prenom"];
		$sexe=$_POST["sexeI"];
		$rue=$_POST["rue"];
		$numero=$_POST["numero"];
		$ville=$_POST["ville"];
		$cp=$_POST["cp"];
		$pays=$_POST["pays"];
		$email=$_POST["email"];
		$données=$_POST["Données"];
		$newsletter=$_POST["Newsletter"];
		$MDP=$_POST["MDP"];
		
		//Enregistrons les données dans la session
		$_SESSION["nom"]=$nom;
		$_SESSION["prenom"]=$prenom;
		$_SESSION["sexe"]=$sexe;
		$_SESSION["rue"]=$rue;
		$_SESSION["numero"]=$numero;
		$_SESSION["ville"]=$ville;
		$_SESSION["cp"]=$cp;
		$_SESSION["pays"]=$pays;
		$_SESSION["email"]=$email;
		$_SESSION["données"]=$données;
		$_SESSION["newsletter"]=$newsletter;
		$_SESSION["MDP"]=$MDP;
		
		//Désormais créons des cookies pour chacune des valeurs (1 jour)
		setcookie("nom",$nom,time()+3600*24);
		setcookie("prenom",$prenom,time()+3600*24);
		setcookie("sexe",$sexe,time()+3600*24);
		setcookie("rue",$rue,time()+3600*24);
		setcookie("numero",$numero,time()+3600*24);
		setcookie("ville",$ville,time()+3600*24);
		setcookie("cp",$cp,time()+3600*24);
		setcookie("ville",$ville,time()+3600*24);
		setcookie("pays",$pays,time()+3600*24);
		setcookie("email",$email,time()+3600*24);
		setcookie("données",$données,time()+3600*24);
		setcookie("newsletter",$newsletter,time()+3600*24);
		setcookie("MDP",$MDP,time()+3600*24);
		header('Location: login.php');
		exit();
	}
	else {
		echo 'Vos mots de passes ne correspondent pas. <a href="inscription.php"> Réessayer </a>';
	}
}
?>

	


