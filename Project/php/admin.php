<!DOCTYPE html>
<html lang="fr">
<head>
    <link rel="stylesheet" href="header/admin.css">
    <?php 
		require_once("head/head.php");
		require_once("../header/header.php");
		require_once("../footer/footer.php");
		inserthead("Boutique - PixelPlay") ?>
</head>
<body>
<?php insertheader(); ?>
	<div class="container">
		<main class="centre">
        <h1>Liste des produits</h1>
        <table border="1">
    <tr>
        <th>Nom du produit</th>
        <th>Action</th>
    </tr>
    
    <?php
    // Connexion à la base de données
    $servername = "localhost";
    $username = "root";
    $password = "";
    $dbname = "project";
    $user_id = $_SESSION['user_id'];

    if ($_SESSION['type']=="Admin"){

    $conn = new mysqli($servername, $username, $password, $dbname);
    if ($conn->connect_error) {
        die("La connexion a échoué : " . $conn->connect_error);
    }

    // Sélection des produits depuis la base de données
        $sql = "SELECT produit_id, nom, user_id FROM produit";
        $result = $conn->query($sql);
        $sql2 = "SELECT * FROM user WHERE type !='Admin'";
        $result2 = $conn->query($sql2);

        if ($result->num_rows > 0) {
            while($row = $result->fetch_assoc()) {
                echo "<tr>";
                echo "<td>" . $row["nom"]."</td>";
                echo "<td><a href='supprimer_produit.php?id=" . $row["produit_id"] . "'>Supprimer</a></td>";
                echo "</tr>";
            }
            ?>
            <tr>
                <th>Nom de l'utilisateur</th>
                <th>Action</th>
            </tr>
            <?php
        } 
        if($result2->num_rows > 0) {
            while($row = $result2->fetch_assoc()) {
                echo "<tr>";
                echo "<td>" .$row["nom"]." ".$row["prenom"]."</td>";
                echo "<td><a href='delete_user.php?id=".$row['user_id']."'>Supprimer</a></td>";
                echo "</tr>";
            }
            
        }else {
            echo "Base de donnée vide";
        }
        $conn->close();

    }
    else header("Location: login.php");
                    exit();
?>
</table>
        </main>
		<?php insertfooter() ?>
	</div>
</body>
</html>