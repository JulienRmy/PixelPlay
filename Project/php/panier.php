<?php require_once("head/head.php");
	require_once("../header/header.php");
	require_once("panierfunction.php");
	require_once("../footer/footer.php");
	include_once("config.php"); 
	?>

<!DOCTYPE html>
<head>
	<?php include_once("config.php");
	inserthead("Panier - PixelPlay"); ?>
	<link rel="stylesheet" type="text/css" href="../panier/panier.css">

</head>
<body>
	<?php insertheader();?>

	
	<div class="container">
		<main class="centre">
			<?php if($_SESSION['type']=="Client"|| $_SESSION['type']=="Admin"){
				echo '<div class="bandeau">
					<h1>Votre panier</h1>
					<div>';
						panier();
						prixTotal();
				echo
					'</div>
					</div>';
			}else header("Location: login.php");
            		exit();?>
			
		</main>
			<?php insertfooter() ?>
	</div>

</body>
</html>