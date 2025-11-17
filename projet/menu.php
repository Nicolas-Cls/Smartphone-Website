<!DOCTYPE html>
<html>
<head>
<title> Menu </title>
</head>
<body>

<div class="menu">
<ul>
<li> <a href="index.php"> Accueil </a> </li>
<li> <a href="Fixes.php"> Nos téléphones fixes </a> </li> 
<li> <a href="Smart.php"> Nos smartphones </a> </li>
<li> <a href="Concours.php"> Le grand jeu concours </a>  </li>
<li> <a href="Panier.php"> Mon panier </a>  </li>
<?php if (isset($_SESSION['prenom']) && $_SESSION['nom']) { ?>
    <li><a href="profil1.php"> <?php echo $_SESSION['prenom'] . ' ' . $_SESSION['nom']; ?></a></li>
    <li><a href="deconnexion.php">Déconnexion</a></li>
<?php } else { ?>
    <li> <a href="login.php"> S'identifier </a>  </li>
  <?php } ?>
</ul>
</div>

</body>
</html>