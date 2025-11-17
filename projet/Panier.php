<?php
	session_start();
//Ici les "-produit" seront les données pour le bouton pour retirer une unité du produit en question
if (isset($_GET["-nbPhillipe3GHD"])){
	$_SESSION["nbPhillipe3GHD"]=$_SESSION["nbPhillipe3GHD"]-1;
}
if (isset($_GET["-nbPhillipe9DFG"])){
	$_SESSION["nbPhillipe9DFG"]=$_SESSION["nbPhillipe9DFG"]-1;
}
if (isset($_GET["-nbDebilophone3GEN"])){
	$_SESSION["nbDebilophone3GEN"]=$_SESSION["nbDebilophone3GEN"]-1;
}
if (isset($_GET["-nbVieillophone"])){
	$_SESSION["nbVieillophone"]=$_SESSION["nbVieillophone"]-1;
}
if (isset($_GET["-nbAilphone58"])){
	$_SESSION["nbAilphone58"]=$_SESSION["nbAilphone58"]-1;
}
if (isset($_GET["-nbUwaweip30"])){
	$_SESSION["nbUwaweip30"]=$_SESSION["nbUwaweip30"]-1;
}
if (isset($_GET["-nbMatarollaG100"])){
	$_SESSION["nbMatarollaG100"]=$_SESSION["nbMatarollaG100"]-1;
}
if (isset($_GET["-nbSamsaouleA1"])){
	$_SESSION["nbSamsaouleA1"]=$_SESSION["nbSamsaouleA1"]-1;
}
//Ici les "+produit" seront les données pour le bouton pour ajouter une unité du produit en question
if (isset($_GET["+nbPhillipe3GHD"])){
	$_SESSION["nbPhillipe3GHD"]=$_SESSION["nbPhillipe3GHD"]+1;
}
if (isset($_GET["+nbPhillipe9DFG"])){
	$_SESSION["nbPhillipe9DFG"]=$_SESSION["nbPhillipe9DFG"]+1;
}
if (isset($_GET["+nbDebilophone3GEN"])){
	$_SESSION["nbDebilophone3GEN"]=$_SESSION["nbDebilophone3GEN"]+1;
}
if (isset($_GET["+nbVieillophone"])){
	$_SESSION["nbVieillophone"]=$_SESSION["nbVieillophone"]+1;
}
if (isset($_GET["+nbAilphone58"])){
	$_SESSION["nbAilphone58"]=$_SESSION["nbAilphone58"]+1;
}
if (isset($_GET["+nbUwaweip30"])){
	$_SESSION["nbUwaweip30"]=$_SESSION["nbUwaweip30"]+1;
}
if (isset($_GET["+nbMatarollaG100"])){
	$_SESSION["nbMatarollaG100"]=$_SESSION["nbMatarollaG100"]+1;
}
if (isset($_GET["+nbSamsaouleA1"])){
	$_SESSION["nbSamsaouleA1"]=$_SESSION["nbSamsaouleA1"]+1;
}
//Pour la vidange du panier on va unset chaque $_SESSION["produit"] mieux que clear la session car sinon on perd toutes les infos de la session
if (isset($_GET["vider"])){
	unset ($_SESSION["nbPhillipe3GHD"]);
	unset ($_SESSION["nbPhillipe9DFG"]);
	unset ($_SESSION["nbDebilophone3GEN"]);
	unset ($_SESSION["nbAilphone58"]);
	unset ($_SESSION["nbUwaweip30"]);
	unset ($_SESSION["nbMatarollaG100"]);
	unset ($_SESSION["nbSamsaouleA1"]);
	unset ($_SESSION["nbVieillophone"]);
}
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8">
<title> Mega phone </title>
<link rel="stylesheet" href="Css3.css">
</head>
<body>

<?php
	include("header.php");
	?>
	
<?php
	include("menu.php");
	?>

<style>
 table,tr,td {
    border-style : solid ;
    border-width : 1px;
    border-color : blue ;
    border-radius : 2px;
    border-collapse : collapse ;
    text-align: center;
    margin-left:auto;
    margin-right: auto;
    font-size:22px;
    font-family:"calibri";
}
 td,tr{
    padding-left:4px; 
    padding-top:8px ;
    padding-right:4px;
    padding-bottom:8px;
}
</style>
<div class="contenu">


<h2> Mon panier </h2>
<table>
<?php
//On créé le tableau qui sera le panier et on encode les prix pour chaque produit
if(isset($_SESSION["nbPhillipe3GHD"])){
	$p1=$_SESSION["nbPhillipe3GHD"]*79.99;
}
else{
    $p1=0;
}
if(isset($_SESSION["nbPhillipe9DFG"])){
	$p2=$_SESSION["nbPhillipe9DFG"]*149.99;
}
else{
    $p2=0;
}
if(isset($_SESSION["nbDebilophone3GEN"])){
	$p3=$_SESSION["nbDebilophone3GEN"]*39.99;
}
else{
    $p3=0;
}
if(isset($_SESSION["nbVieillophone"])){
	$p4=$_SESSION["nbVieillophone"]*124.99;
}
else{
    $p4=0;
}
if(isset($_SESSION["nbAilphone58"])){
	$p5=$_SESSION["nbAilphone58"]*999.99;
}
else{
    $p5=0;
}
if(isset($_SESSION["nbUwaweip30"])){
	$p6=$_SESSION["nbUwaweip30"]*666.66;
}
else{
    $p6=0;
}
if(isset($_SESSION["nbMatarollaG100"])){
	$p7=$_SESSION["nbMatarollaG100"]*274.99;
}
else{
    $p7=0;
}
if(isset($_SESSION["nbSamsaouleA1"])){
	$p8=$_SESSION["nbSamsaouleA1"]*830;
}
else{
    $p8=0;
}
$ptotal=$p1+$p2+$p3+$p4+$p5+$p6+$p7+$p8;
$reduc=$ptotal*0.21*(-1);
$reduc1= round($reduc, 2);
$ptotal2=$ptotal+$reduc1;
if($ptotal<=0){
	echo"<h3> Votre panier est vide, peut-être voulez vous voir <a href =\"Fixes.php\" > nos téléphones fixes </a> ou <a href=\"Smart.php\"> nos smartphones</a>.<br /></h3>";
}
else { 
    echo  "<tr> <td>Nom du produit</td>
		   <td>Prix unitaire</td>
           <td>Quantité</td>
		   <td>Sous-total</td>
		   <td>Retirer/ajouter</td> </tr>";	
}
if(isset($_SESSION["nbPhillipe3GHD"]) && $_SESSION["nbPhillipe3GHD"] >=1){
	echo "<tr><td>Téléphone fixe Phillipe 3GHD</td>
		      <td>79,99€</td>
			  <td>".$_SESSION["nbPhillipe3GHD"]."</td>
			  <td>".$p1."€</td>
			  <td>
			  <form action='Panier.php' method='GET'>
			  <input type='submit' value='-' name='-nbPhillipe3GHD'/><input type='submit' value='+' name='+nbPhillipe3GHD'/>
			  </form>
			  </td>
			  </tr>";
}
if(isset($_SESSION["nbPhillipe9DFG"]) && $_SESSION["nbPhillipe9DFG"] >=1){
	echo "<tr><td>Téléphone fixe Phillipe 9DFG</td>
		      <td>149,99€</td>
			  <td>".$_SESSION["nbPhillipe9DFG"]."</td>
			  <td>".$p2."€</td>
			  <td>
			  <form action='Panier.php' method='GET'>
			  <input type='submit' value='-' name='-nbPhillipe9DFG'/><input type='submit' value='+' name='+nbPhillipe9DFG'/>
			  </form>
			  </td>
			  </tr>";
}
if(isset($_SESSION["nbDebilophone3GEN"]) && $_SESSION["nbDebilophone3GEN"] >=1){
	echo "<tr><td>Téléphone fixe Debilophone 3GEN</td>
		      <td>39,99€</td>
			  <td>".$_SESSION["nbDebilophone3GEN"]."</td>
			  <td>".$p3."€</td>
			  <td>
			  <form action='Panier.php' method='GET'>
			  <input type='submit' value='-' name='-nbDebilophone3GEN'/><input type='submit' value='+' name='+nbDebilophone3GEN'/>
			  </form>
			  </td>
			  </tr>";
}
if(isset($_SESSION["nbVieillophone"]) && $_SESSION["nbVieillophone"] >=1){
	echo "<tr><td>Téléphone fixe Vieillophone</td>
		      <td>124,99€</td>
			  <td>".$_SESSION["nbVieillophone"]."</td>
			  <td>".$p4."€</td>
			  <td>
			  <form action='Panier.php' method='GET'>
			  <input type='submit' value='-' name='-nbVieillophone'/><input type='submit' value='+' name='+nbVieillophone'/>
			  </form>
			  </td>
			  </tr>";
}
if(isset($_SESSION["nbAilphone58"]) && $_SESSION["nbAilphone58"] >=1){
	echo "<tr><td>Smartphone Ailphone 58</td>
		      <td>999,99€</td>
			  <td>".$_SESSION["nbAilphone58"]."</td>
			  <td>".$p5."€</td>
			  <td>
			  <form action='Panier.php' method='GET'>
			  <input type='submit' value='-' name='-nbAilphone58'/><input type='submit' value='+' name='+nbAilphone58'/>
			  </form>
			  </td>
			  </tr>";
}
if(isset($_SESSION["nbUwaweip30"]) && $_SESSION["nbUwaweip30"] >=1){
	echo "<tr><td>Smartphone  Uwawei p30</td>
		      <td>666,66€</td>
			  <td>".$_SESSION["nbUwaweip30"]."</td>
			  <td>".$p6."€</td>
			  <td>
			  <form action='Panier.php' method='GET'>
			  <input type='submit' value='-' name='-nbUwaweip30'/><input type='submit' value='+' name='+nbUwaweip30'/>
			  </form>
			  </td>
			  </tr>";
}
if(isset($_SESSION["nbMatarollaG100"]) && $_SESSION["nbMatarollaG100"] >=1){
	echo "<tr><td>Smartphone Matarolla G100</td>
		      <td>274,99€</td>
			  <td>".$_SESSION["nbMatarollaG100"]."</td>
			  <td>".$p7."€</td>
			  <td>
			  <form action='Panier.php' method='GET'>
			  <input type='submit' value='-' name='-nbMatarollaG100'/><input type='submit' value='+' name='+nbMatarollaG100'/>
			  </form>
			  </td>
			  </tr>";
}
if(isset($_SESSION["nbSamsaouleA1"]) && $_SESSION["nbSamsaouleA1"] >=1){
	echo "<tr><td>Smartphone Samsaoule A1,5</td>
		      <td>830€</td>
			  <td>".$_SESSION["nbSamsaouleA1"]."</td>
			  <td>".$p8."€</td>
			  <td>
			  <form action='Panier.php' method='GET'>
			  <input type='submit' value='-' name='-nbSamsaouleA1'/><input type='submit' value='+' name='+nbSamsaouleA1'/>
			  </form>
			  </td>
			  </tr>";
}
if($ptotal>=2100){
	echo "<tr><td></td>
			  <td></td>
			  <td>Super promo sans TVA (-21%) : </td>
			  <td> ".$reduc1."€</td>
			  </tr>";
}
if($ptotal>0&&$ptotal<2100){
	echo "<tr><td></td>
			  <td></td>
			  <td>Total : </td>
			  <td>".$ptotal."€</td>
			  </tr>";
}
elseif($ptotal>=2100) {
	echo"<tr><td></td>
			 <td></td>
			 <td>Total : </td>
		     <td>".$ptotal2."€</td>
		     </tr>";
}

?>

</table>

<?php
if(isset($_SESSION["nbPhillipe3GHD"])OR isset($_SESSION["nbPhillipe9DFG"]) OR isset($_SESSION["nbDebilophone3GEN"]) OR isset($_SESSION["nbVieillophone"]) OR isset($_SESSION["nbAilphone58"]) OR isset($_SESSION["nbUwaweip30"])OR isset($_SESSION["nbMatarollaG100"]) OR isset($_SESSION["nbSamsaouleA1"])){
	echo "<form id='vider' method='GET' action='Panier.php'>
		  <input type='submit' name='vider' value='Vider le panier'>
		  </form><br/>";
}

?>

<form action="" method="GET">


</div>

<?php
	include("footer.php");
	?>
</body>
</html>