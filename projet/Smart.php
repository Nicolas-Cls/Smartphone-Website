<?php
  session_start();
?>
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

<?php

if(isset ($_GET["nbAilphone58"])){
               
                if(isset ($_SESSION["nbAilphone58"])){
                    $_SESSION["nbAilphone58"]=$_SESSION["nbAilphone58"]+$_GET["nbAilphone58"];
        }
        else {
          $_SESSION["nbAilphone58"]=$_GET["nbAilphone58"];
        }
              
        if ($_GET["nbAilphone58"]>0){
          echo "Vos désirs ont été ajoutés au panier !";
        }
        }
if(isset ($_GET["nbUwaweip30"])){
               
                if(isset ($_SESSION["nbUwaweip30"])){
                    $_SESSION["nbUwaweip30"]=$_SESSION["nbUwaweip30"]+$_GET["nbUwaweip30"];
        }
        else {
          $_SESSION["nbUwaweip30"]=$_GET["nbUwaweip30"];
        }
              
        if ($_GET["nbUwaweip30"]>0){
          echo "Vos désirs ont été ajoutés au panier !";
        }
        }
if(isset ($_GET["nbMatarollaG100"])){
               
                if(isset ($_SESSION["nbMatarollaG100"])){
                    $_SESSION["nbMatarollaG100"]=$_SESSION["nbMatarollaG100"]+$_GET["nbMatarollaG100"];
        }
        else {
          $_SESSION["nbMatarollaG100"]=$_GET["nbMatarollaG100"];
        }
              
        if ($_GET["nbMatarollaG100"]>0){
          echo "Vos désirs ont été ajoutés au panier !";
        }
        }
if(isset ($_GET["nbSamsaouleA1"])){
               
                if(isset ($_SESSION["nbSamsaouleA1"])){
                    $_SESSION["nbSamsaouleA1"]=$_SESSION["nbSamsaouleA1"]+$_GET["nbSamsaouleA1"];
        }
        else {
          $_SESSION["nbSamsaouleA1"]=$_GET["nbSamsaouleA1"];
        }
              
        if ($_GET["nbSamsaouleA1"]>0){
          echo "Vos désirs ont été ajoutés au panier !";
        }
        }
?>

<h2> Nos smartphones </h2>
<h4> Profitez de notre offre exceptionnelle "la TVA pas pour moi" et économisez 21% à l'achat d'un minum de 2100€ de nos produits !! </h>
<div class="produit">
		<img src="Smart1.jpg">
		<h2> Ail phone 58 </h2>
		<p> Sommum de la technologie et du design, l'Ail phone 58 est un must pour l'année 2023 <br /> <br /> <br /> </p>
		<p>Prix : 999,99€</p>
		<form action=""  method="GET">
		<p> <input type="number" name="nbAilphone58" min="0" max="100" required /> <br /> </p>
		<p> <input type="image" src="PanierA.jpg"/> </p>
		</form>
	</div>
	<div class="produit">
		<img src="Smart3.jpg">
		<h2> Uwawei p30 light </h2>
		<p> Avec ses 3 appareils photos, le Uwawei p30 light est un vrai bijou de technologie qui vous permet de faire des photos comme un pro avec un smartphone ! </p>
		<p>Prix : 666,66€</p>
		<form action=""  method="GET">
		<p> <input type="number" name="nbUwaweip30" min="0" max="100" required /> <br /> </p>
		<p> <input type="image" src="PanierA.jpg"/> </p>
		</form>
	</div>
	<div class="produit">
		<img src="Smart3b.jpg">
		<h2> Matarolla G100 </h2>
		<p> Le Matarolla G100 est parfait pour ceux qui veulent un smartphone ultra performant aux moindres coûts <br /> <br /> <br /> </p>
		<p>Prix : 274,99€</p>
		<form action=""  method="GET">
		<p> <input type="number" name="nbMatarollaG100" min="0" max="100" required /> <br /> </p>
		<p> <input type="image" src="PanierA.jpg"/> </p>
		</form>
	</div>
	<div class="produit">
		<img src="Smart4.jpg">
		<h2> Samsaoule A1,5</h2>
		<p> Le Samsaoule A1,5 est le plus performant des smartphones et le tout avec un design extrêmemnt épuré ! <br /> <br /> <br /> </p>
		<p>Prix : 830€</p>
		<form action=""  method="GET">
		<p> <input type="number" name="nbSamsaouleA1" min="0" max="100" required /> <br /> </p>
		<p> <input type="image" src="PanierA.jpg"/> </p>
		</form>
	</div>
<br />
</div>

<?php
	include("footer.php");
	?>
</body>
</html>