<?php
  session_start();
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8">
<title> Mega Phone </title>
<link rel="stylesheet" href="Css3.css"/>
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

if(isset ($_GET["nbPhillipe3GHD"])){
               
                if(isset ($_SESSION["nbPhillipe3GHD"])){
                    $_SESSION["nbPhillipe3GHD"]=$_SESSION["nbPhillipe3GHD"]+$_GET["nbPhillipe3GHD"];
        }
        else {
          $_SESSION["nbPhillipe3GHD"]=$_GET["nbPhillipe3GHD"];
        }
              
        if ($_GET["nbPhillipe3GHD"]>0){
          echo "Vos désirs ont été ajoutés au panier !";
        }
        }
if(isset ($_GET["nbPhillipe9DFG"])){
               
                if(isset ($_SESSION["nbPhillipe9DFG"])){
                    $_SESSION["nbPhillipe9DFG"]=$_SESSION["nbPhillipe9DFG"]+$_GET["nbPhillipe9DFG"];
        }
        else {
          $_SESSION["nbPhillipe9DFG"]=$_GET["nbPhillipe9DFG"];
        }
              
        if ($_GET["nbPhillipe9DFG"]>0){
          echo "Vos désirs ont été ajoutés au panier !";
        }
        }
if(isset ($_GET["nbDebilophone3GEN"])){
               
                if(isset ($_SESSION["nbDebilophone3GEN"])){
                    $_SESSION["nbDebilophone3GEN"]=$_SESSION["nbDebilophone3GEN"]+$_GET["nbDebilophone3GEN"];
        }
        else {
          $_SESSION["nbDebilophone3GEN"]=$_GET["nbDebilophone3GEN"];
        }
              
        if ($_GET["nbDebilophone3GEN"]>0){
          echo "Vos désirs ont été ajoutés au panier !";
        }
        }
if(isset ($_GET["nbVieillophone"])){
               
                if(isset ($_SESSION["nbVieillophone"])){
                    $_SESSION["nbVieillophone"]=$_SESSION["nbVieillophone"]+$_GET["nbVieillophone"];
        }
        else {
          $_SESSION["nbVieillophone"]=$_GET["nbVieillophone"];
        }
              
        if ($_GET["nbVieillophone"]>0){
          echo "Vos désirs ont été ajoutés au panier !";
        } 
        }
?>
<h2> Nos téléphones fixes </h2>
<h4> Profitez de notre offre exceptionnelle "la TVA pas pour moi" et économisez 21% à l'achat d'un minum de 2100€ de nos produits !! </h4>
<div class="produit">
		<img src="Fixe1.jpg">
		<h2>Phillippe 3GHD </h2>
		<p>Bluetooth et abordable, parfait pour les indépendants <br /> <br /></p>
		<p>Prix : 79,99€</p>
		<form action=""  method="GET">
		<p> <input type="number" name="nbPhillipe3GHD" min="0" max="100" required /> <br /> </p>
		<p> <input type="image" src="PanierA.jpg"/> <br /> </p> 
		
		</form>
		
	</div>
	<div class="produit">
		<img src="Fixe2.jpg">
		<h2>Phillippe 9DFG SMART </h2>
		<p> Bluetooth & tactile, un bijou de technologie de la marque néérlandaise </p>
		<p>Prix : 149,99€</p>
		<form action=""  method="GET">
		<p> <input type="number" name="nbPhillipe9DFG" min="0" max="100" required /> <br /> </p>
		<p> <input type="image" src="PanierA.jpg"/> </p>
		</form>
	</div>
	<div class="produit">
		<img src="Fixe3.jpg">
		<h2>Debilophone 3GEN</h2>
		<p> Très fonctionnel et peu cher, parfait pour les particuliers <br /> <br /></p>
		<p>Prix : 39,99€</p>
		<form action=""  method="GET">
		<p> <input type="number" name="nbDebilophone3GEN" min="0" max="100" required /> <br /> </p>
		<p> <input type="image" src="PanierA.jpg"/> </p>
		</form>
		
	</div>
	<div class="produit">
		<img src="Fixe4.jpg">
		<h2>Vieillophone</h2>
		<p> Un magnifique téléphone vintage, parfait pour des décos super fun ! </p>
		<p>Prix : 124,99€</p>
		<form action=""  method="GET">
		<p> <input type="number" name="nbVieillophone" min="0" max="100" required /> <br /> </p>
		<p> <input type="image" src="PanierA.jpg"/> </p>
		</form>
		</div>

</div>
<?php
	include("footer.php");
	?>
</body>
</html>