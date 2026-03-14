<!DOCTYPE html>
<head>
	<?php 
	include_once("config.php");
	require_once("head/head.php");
	require_once("../header/header.php");
	require_once("../footer/footer.php");
	inserthead("Produit numéro : ".$_GET['id']); ?>
		
</head>
<body>
	<?php insertheader() ?>
	<div class="container">
		<main class="centre">
		<?php
// Vérification si l'ID du produit à supprimer est passé en paramètre
if(isset($_GET['id']) && !empty($_GET['id'])){ ?>
    
	<h1>Description du produit :</h1>
	
	<?php // Connexion à la base de données
    $servername = "localhost";
    $username = "root";
    $password = "";
    $dbname = "project";
	$id_produit = $_GET['id'];

    $conn = new mysqli($servername, $username, $password, $dbname);
    if ($conn->connect_error) {
        die("La connexion a échoué : " . $conn->connect_error);
    }
	$sql = "SELECT produit_id, nom, image, prix, descriptif FROM produit WHERE produit_id = $id_produit";
	$result = $conn->query($sql);
	$sql2 = "SELECT * FROM commentaire WHERE produit_id = $id_produit";
	$result2 = $conn->query($sql2);

        if ($result->num_rows > 0) {
            while($row = $result->fetch_assoc()) {
				if ($row['image']!=""){
					echo "<img src='../product_image/".$row['image']."'><br>";
				}
				echo $row['nom']."<br>";
				echo $row['prix']." €<br>";
				echo $row['descriptif']."<br>";

				if ($_SESSION['type']=="Client") {
            		echo '<form action = "addpanierTraitement.php" method="post" id="form'. $row['produit_id'].'">';
            		echo '<input type ="hidden" name="id_user" value="' . $_SESSION["user_id"].'">';
            		echo '<input type ="hidden" name="id_produit" value="'. $id_produit . '">';
            		echo '</form>';
            		echo '<button type="submit" class="addpanier" form="form' . $id_produit . '" value="Submit">Ajouter au panier</button>';
            		echo "</div>";
        		}
        		else{
            		echo '<form action = "traitementPanier.php" method="post" id="form">';
            		echo '</form>';
            		echo '<button type="submit" class="addpanier" form="form" value="Submit">Ajouter au panier</button>';
            		echo "</div>";
        			}	


				echo '<h2>Votre Commentaire :</h2><br><form action="traitement_commentaire.php" method="get">
				<input type="hidden" name="produit_id" value="'.$_GET['id'].'">
				<input type="hidden" name="user_id" value="'.$_SESSION['user_id'].'">
				<input type="text" name="commentaire" class="searchtxt" placeholder="Commenter">
				<button type="submit">Envoyer</button></form><br>
				<input type="file" name="image" value="Image"><br>';
				$nom = $row['nom'];
           }
		   		
        } 
		echo '<h2>Commentaires :</h2><br>';
		if ($result2->num_rows > 0){
			while($row = $result2->fetch_assoc()) {
				if ($row['image']!=""){
					echo '<table><tr><td>'.$nom.' a publié '.$row["commentaire"].'<br>Date : '.$row["date_publication"].'<img src="image/'.$row["image"].'"</tr></table>';
				}
				echo '<table><tr><td>'.$nom.' a publié '.$row["commentaire"].'<br>Date : '.$row["date_publication"].'</tr></table>';
			}
		} 
		else {
            echo "Aucun commentaire.";
        }
        $conn->close();
	
	

} else {
    echo "L'ID du produit n'est pas spécifié.";
}
?>
			

		</main>
		<?php insertfooter(); ?> 
	</div>
</body>
</html>