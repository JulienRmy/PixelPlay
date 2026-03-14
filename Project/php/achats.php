

<!DOCTYPE html>

<head>
	<?php require_once("head/head.php");
	require_once("../header/header.php");
	require_once("../footer/footer.php");
	include_once("config.php");
	inserthead("Achats - PixelPlay"); ?>
	<link rel="stylesheet" type="text/css" href="">
</head>
<body>
	<?php insertheader() ?>
	<div class="container">
		<main class="centre">

			
			<?php 
			function achats(){
				if($_SESSION['type']=="Client"){

					global $db;
					$command= $db->prepare("SELECT * FROM achats WHERE user_id = ?");
					$command->bind_param("i",$_SESSION['user_id']); 
					$command->execute();
					$result= $command->get_result();

					echo '<table style="width:100%">
					<tr>
						<th>Produit</th>
						<th>Prix</th>
						<th>Date></th>
					<tr>';

					while($produit = $result->fetch_assoc()){
						echo '<tr><td>' . $produit['nom'] . '</td>';
						echo '<td>' . $produit['prix'] . '</td>';
						echo '<td>' . $produit['date'] . '<td></tr>';
					}
					echo'</table>';

				}else {header("Location: login.php");
            		exit();}
            	}
            achats();
			?>
			
		</main>
	</div>
	<?php insertfooter() ?>
</body>
</html>