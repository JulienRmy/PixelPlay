<?php
// Vérification si l'ID du produit à supprimer est passé en paramètre
if(isset($_GET['id']) && !empty($_GET['id'])){
    // Connexion à la base de données
    $servername = "localhost";
    $username = "root";
    $password = "";
    $dbname = "project";

    $conn = new mysqli($servername, $username, $password, $dbname);
    if ($conn->connect_error) {
        die("La connexion a échoué : " . $conn->connect_error);
    }

    // Préparation de la requête pour supprimer le produit
    $id_user = $_GET['id'];
    $sql = "DELETE FROM user WHERE user_id = $id_user";

    // Exécution de la requête
    if ($conn->query($sql) === TRUE) {
        header("Location: admin.php");
    } else {
        echo "Erreur lors de la suppression de l'utilisateur : " . $conn->error;
    }

    $conn->close();
} else {
    echo "L'ID de l'utilisateur à supprimer n'est pas spécifié.";
}
?>