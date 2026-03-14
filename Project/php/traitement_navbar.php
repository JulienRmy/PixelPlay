<!DOCTYPE html>
	<head>
        <?php 
        require_once("head/head.php");
        require_once("../header/header.php");
        require_once("../footer/footer.php");
        inserthead("Connexion - PixelPlay") ?> 
	</head>
	<body>
        <?php insertheader(); ?>
        <div class="container">
            <main class="centre">
            <?php 
            
            if ($_SERVER["REQUEST_METHOD"] == "GET"){
                // Récupération des données du formulaire
                $searchbar= strtoupper($_GET["searchbar"]);
                
                // Connexion à la base de données
                    $servername = "localhost";
                    $username = "root";
                    $password = "";
                    $dbname = "project";
                // Création de la connexion
                    $conn = new mysqli($servername, $username, $password, $dbname);

                // Vérification de la connexion
                    if ($conn->connect_error) {
                        die("La connexion a échoué : " . $conn->connect_error);
                    }

                //requete sql
                    $sql = "SELECT * FROM produit WHERE upper(nom) like '%$searchbar%'";
                    $sql2 = "SELECT p.* FROM produit p inner join user u ON p.user_id = u.user_id WHERE upper(u.nom) like '%$searchbar%'";
                    $result = $conn->query($sql);
                    $result2 = $conn->query($sql2);

                if ($result->num_rows > 0) {
                    echo "<h2>Résultats de la recherche :</h2>";
                    while($row = $result->fetch_assoc()) {
                        if ($row['image']!=""){
                            echo "<img src='../product_image/".$row['image']."'width='200px' height='150px'><br>";
                        }
                        echo $row["nom"] . "";
                        echo "<a href='page_produit.php?id=" . $row["produit_id"] . "'>Détails</a>";
                        echo "";
                    }
                } else if ($result2->num_rows > 0) {
                    while($row = $result2->fetch_assoc()) {
                        if ($row['image']!=""){
                            echo "<a href='page_produit.php?id=". $row["produit_id"] ."'><img src='../product/image/".$row['image']."' width='200px' height='150px'>Test</a><br>";
                        }
                        echo "" . $row["nom"] . "";
                        echo "<a href='page_produit.php?id=" . $row["produit_id"] . "'>Détails</a>";
                    }
                } else {
                    echo "Aucun produit trouvé.";
                }
                $conn->close();
            }
            
            
            ?>
            </main>	
	    </div> 
        <?php insertfooter(); ?>
	</body>
<html>